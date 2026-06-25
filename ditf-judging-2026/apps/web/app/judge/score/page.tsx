"use client";

import { Suspense, useEffect, useMemo, useState } from "react";
import { useSearchParams, useRouter } from "next/navigation";
import { Button } from "@heroui/react";
import { api } from "../../../lib/api";

type Item = { id: string; code: string; description: string; maxMark: number };
type Group = { id: string; title: string; maxMark: number; items: Item[] };
type Sheet = {
  exhibitor: { id: string; companyName: string; standLocation?: string };
  category: { id: string; name: string };
  rubric: { name: string; totalPoints: number; groups: Group[] };
  myScores: Record<string, number>;
};

function ScoreSheet() {
  const exhibitorId = useSearchParams().get("exhibitor") || "";
  const router = useRouter();
  const [sheet, setSheet] = useState<Sheet | null>(null);
  const [values, setValues] = useState<Record<string, number>>({});
  const [error, setError] = useState<string | null>(null);
  const [saving, setSaving] = useState(false);
  const [saved, setSaved] = useState(false);

  useEffect(() => {
    if (!exhibitorId) {
      setError("No exhibitor selected.");
      return;
    }
    api<Sheet>(`/judge/exhibitors/${exhibitorId}/sheet`)
      .then((s) => {
        setSheet(s);
        setValues(s.myScores || {});
      })
      .catch(() => setError("Could not load the scoring sheet. Log in as an assigned judge."));
  }, [exhibitorId]);

  const groupTotals = useMemo(() => {
    const t: Record<string, number> = {};
    sheet?.rubric.groups.forEach((g) => {
      t[g.id] = g.items.reduce((sum, it) => sum + (Number(values[it.id]) || 0), 0);
    });
    return t;
  }, [values, sheet]);

  const grandTotal = useMemo(
    () => Object.values(groupTotals).reduce((a, b) => a + b, 0),
    [groupTotals]
  );

  function setItem(item: Item, raw: string) {
    let v = Number(raw);
    if (Number.isNaN(v)) v = 0;
    v = Math.max(0, Math.min(item.maxMark, v));
    setValues((prev) => ({ ...prev, [item.id]: v }));
    setSaved(false);
  }

  async function submit() {
    if (!sheet) return;
    setSaving(true);
    setError(null);
    try {
      const items = sheet.rubric.groups.flatMap((g) =>
        g.items.map((it) => ({ rubricItemId: it.id, value: Number(values[it.id]) || 0 }))
      );
      await api(`/judge/exhibitors/${exhibitorId}/scores`, { method: "POST", body: JSON.stringify({ items }) });
      setSaved(true);
      setTimeout(() => router.push("/judge"), 800);
    } catch (e: any) {
      setError("Save failed. " + e.message);
    } finally {
      setSaving(false);
    }
  }

  if (error) return <div className="alert alert-warning">{error}</div>;
  if (!sheet) return <div className="flex justify-center py-10"><span className="loading loading-spinner loading-lg text-primary" /></div>;

  const pct = Math.round((grandTotal / sheet.rubric.totalPoints) * 100);

  return (
    <div className="space-y-4 pb-28">
      <div>
        <h1 className="text-2xl font-bold text-primary">{sheet.exhibitor.companyName}</h1>
        <p className="text-sm text-base-content/60">
          {sheet.category.name} · {sheet.exhibitor.standLocation || "stand location n/a"} · {sheet.rubric.name}
        </p>
      </div>

      {sheet.rubric.groups.map((g) => (
        <div key={g.id} className="card bg-base-100 shadow">
          <div className="card-body">
            <div className="flex items-center justify-between">
              <h2 className="card-title text-base">{g.title}</h2>
              <span className="badge badge-lg">{groupTotals[g.id] || 0} / {g.maxMark}</span>
            </div>
            <div className="divide-y divide-base-200">
              {g.items.map((it) => (
                <div key={it.id} className="flex items-center gap-4 py-3">
                  <div className="flex-1 text-sm">{it.description}</div>
                  <div className="flex items-center gap-2">
                    <input
                      type="number"
                      min={0}
                      max={it.maxMark}
                      value={values[it.id] ?? ""}
                      onChange={(e) => setItem(it, e.target.value)}
                      className="input input-bordered input-sm w-20 text-right"
                    />
                    <span className="text-xs text-base-content/50 w-10">/ {it.maxMark}</span>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      ))}

      {/* Sticky total bar */}
      <div className="fixed inset-x-0 bottom-0 border-t border-base-300 bg-base-100/95 backdrop-blur">
        <div className="mx-auto flex max-w-6xl items-center gap-4 p-3">
          <div className="flex-1">
            <div className="flex items-center justify-between text-sm">
              <span>Total</span>
              <span className="font-semibold">{grandTotal} / {sheet.rubric.totalPoints}</span>
            </div>
            <progress className="progress progress-primary w-full" value={pct} max={100} />
          </div>
          {saved && <span className="badge badge-success">Saved</span>}
          <Button color="primary" isLoading={saving} onPress={submit}>Submit scores</Button>
        </div>
      </div>
    </div>
  );
}

export default function ScorePage() {
  // useSearchParams must sit under a Suspense boundary for a static export build.
  return (
    <Suspense fallback={<div className="flex justify-center py-10"><span className="loading loading-spinner loading-lg text-primary" /></div>}>
      <ScoreSheet />
    </Suspense>
  );
}
