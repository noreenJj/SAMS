import { Router } from "express";
import { z } from "zod";
import { prisma } from "../db.js";
import { auth, requireRole } from "../auth.js";
import { phaseToRound, grandFinalists, grandFinalistIds } from "../services/results.js";

const router = Router();
router.use(auth(), requireRole("JUDGE", "ADMIN"));

// Categories assigned to the current judge, with their exhibitors + my scoring progress.
// The active round follows the event phase: round 1 normally, round 2 once the
// second round is open. In round 2 the GRAND category's field is the derived set
// of round-1 first-winners; ordinary/special categories are finished and hidden.
router.get("/assignments", async (req, res) => {
  const judgeId = req.user!.judgeId;
  if (!judgeId) return res.status(400).json({ error: "Not a judge account" });

  const assignments = await prisma.judgeAssignment.findMany({
    where: { judgeId },
    include: {
      category: {
        include: {
          event: { select: { id: true, phase: true } },
          rubric: { include: { groups: { include: { items: true } } } },
          exhibitors: true,
        },
      },
    },
  });

  const result = [];
  for (const a of assignments) {
    const cat = a.category;
    const round = phaseToRound(cat.event.phase);
    const itemCount = cat.rubric?.groups.reduce((n, g) => n + g.items.length, 0) ?? 0;

    let roster = cat.exhibitors;
    if (round >= 2) {
      // Only the grand final is active in round 2.
      if (cat.group !== "GRAND") continue;
      const finalists = await grandFinalists(cat.event.id);
      roster = finalists.map((f) => ({ ...(f.exhibitor as any), categoryId: cat.id })) as typeof cat.exhibitors;
    } else if (cat.group === "GRAND") {
      // The grand final has no field until round 2 opens.
      continue;
    }

    const exhibitors = [];
    for (const ex of roster) {
      const scored = await prisma.score.count({ where: { exhibitorId: ex.id, judgeId, round } });
      exhibitors.push({ ...ex, scoredItems: scored, totalItems: itemCount, complete: itemCount > 0 && scored >= itemCount });
    }
    result.push({
      round,
      category: { id: cat.id, name: cat.name, group: cat.group, rubricId: cat.rubricId },
      exhibitors,
    });
  }
  res.json(result);
});

// Rubric sheet for one exhibitor + this judge's existing scores (for the active round).
router.get("/exhibitors/:id/sheet", async (req, res) => {
  const judgeId = req.user!.judgeId!;
  const exhibitor = await prisma.exhibitor.findUnique({
    where: { id: req.params.id },
    include: {
      event: { select: { phase: true } },
      category: { include: { rubric: { include: { groups: { orderBy: { sort: "asc" }, include: { items: { orderBy: { sort: "asc" } } } } } } } },
    },
  });
  if (!exhibitor) return res.status(404).json({ error: "Exhibitor not found" });
  if (!exhibitor.category.rubric) return res.status(400).json({ error: "Category has no rubric" });

  const round = phaseToRound(exhibitor.event.phase);
  const myScores = await prisma.score.findMany({ where: { exhibitorId: exhibitor.id, judgeId, round } });
  const scoreByItem: Record<string, number> = {};
  for (const s of myScores) scoreByItem[s.rubricItemId] = s.value;

  res.json({
    round,
    exhibitor: { id: exhibitor.id, companyName: exhibitor.companyName, standLocation: exhibitor.standLocation },
    category: { id: exhibitor.category.id, name: exhibitor.category.name },
    rubric: exhibitor.category.rubric,
    myScores: scoreByItem,
  });
});

const scoreSchema = z.object({
  items: z.array(z.object({ rubricItemId: z.string(), value: z.number().min(0) })).min(1),
});

// Bulk submit / update this judge's scores for an exhibitor, for the active round.
router.post("/exhibitors/:id/scores", async (req, res) => {
  const judgeId = req.user!.judgeId!;
  const parsed = scoreSchema.safeParse(req.body);
  if (!parsed.success) return res.status(400).json({ error: parsed.error.flatten() });

  const exhibitor = await prisma.exhibitor.findUnique({
    where: { id: req.params.id },
    include: {
      event: { select: { id: true, phase: true } },
      category: { include: { rubric: { include: { groups: { include: { items: true } } } } } },
    },
  });
  if (!exhibitor?.category.rubric) return res.status(404).json({ error: "Exhibitor/rubric not found" });

  const round = phaseToRound(exhibitor.event.phase);

  // Round 2 is the grand final: only the derived first-winners may be scored, and
  // only by a judge assigned to the GRAND category.
  if (round >= 2) {
    const finalistIds = await grandFinalistIds(exhibitor.event.id);
    if (!finalistIds.includes(exhibitor.id))
      return res.status(403).json({ error: "This exhibitor is not in the second-round field." });
    const onGrand = await prisma.judgeAssignment.count({
      where: { judgeId, category: { eventId: exhibitor.event.id, group: "GRAND" } },
    });
    if (onGrand === 0)
      return res.status(403).json({ error: "You are not assigned to the grand final." });
  }

  // validate item ids + caps
  const itemMap = new Map<string, number>();
  for (const g of exhibitor.category.rubric.groups) for (const it of g.items) itemMap.set(it.id, it.maxMark);

  for (const s of parsed.data.items) {
    const cap = itemMap.get(s.rubricItemId);
    if (cap === undefined) return res.status(400).json({ error: `Unknown rubric item ${s.rubricItemId}` });
    if (s.value > cap) return res.status(400).json({ error: `Score ${s.value} exceeds max ${cap}` });
  }

  await prisma.$transaction(
    parsed.data.items.map((s) =>
      prisma.score.upsert({
        where: { exhibitorId_judgeId_rubricItemId_round: { exhibitorId: exhibitor.id, judgeId, rubricItemId: s.rubricItemId, round } },
        update: { value: s.value },
        create: { exhibitorId: exhibitor.id, judgeId, rubricItemId: s.rubricItemId, value: s.value, round },
      })
    )
  );

  const total = parsed.data.items.reduce((a, b) => a + b.value, 0);
  res.json({ ok: true, round, submittedItems: parsed.data.items.length, judgeTotal: total });
});

export default router;
