"use client";

import { useEffect, useState } from "react";
import Link from "next/link";
import { Button, Modal, ModalContent, ModalHeader, ModalBody, ModalFooter, useDisclosure } from "@heroui/react";
import { api, getUser } from "../../../lib/api";
import { GemPyramid } from "../../../components/GemPyramid";

type Winner = { rank: number; average: number; medal: string; exhibitor: { id: string; companyName: string; standLocation?: string } };
type CategoryResult = { category: { id: string; name: string; group: string }; winners: Winner[] };
type Finalist = { exhibitorId: string; companyName: string; sourceCategory: string; round1Average: number };
type Preview = { grandCategoryId: string | null; grandCategoryName: string | null; judgesAssigned: number; finalists: Finalist[] };

export default function ResultsPage() {
  const [data, setData] = useState<CategoryResult[]>([]);
  const [round, setRound] = useState(1);
  const [isAdmin, setIsAdmin] = useState(false);
  const [msg, setMsg] = useState<string | null>(null);
  const [busy, setBusy] = useState(false);
  const secondRound = useDisclosure();
  const clearConfirm = useDisclosure();
  const [preview, setPreview] = useState<Preview | null>(null);
  const [previewLoading, setPreviewLoading] = useState(false);

  function load(r = round) {
    api<CategoryResult[]>(`/results?round=${r}`).then(setData).catch(() => setData([]));
  }

  useEffect(() => {
    setIsAdmin(getUser()?.role === "ADMIN");
    load(round);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [round]);

  async function compute() {
    setBusy(true);
    setMsg(null);
    try {
      const r = await api<{ categoriesRanked: number }>(`/admin/results/compute?round=${round}`, { method: "POST" });
      setMsg(`Computed results for ${r.categoriesRanked} categories.`);
      load(round);
    } catch (e: any) {
      setMsg("Compute failed (admin login required). " + e.message);
    } finally {
      setBusy(false);
    }
  }

  async function clearResults() {
    clearConfirm.onClose();
    setBusy(true);
    setMsg(null);
    try {
      const r = await api<{ cleared: number }>(`/admin/results/clear?round=${round}`, { method: "POST" });
      setMsg(`Cleared ${r.cleared} result row(s) for Round ${round}. Scores are untouched — Compute to rebuild.`);
      load(round);
    } catch (e: any) {
      setMsg("Could not clear results. " + e.message);
    } finally {
      setBusy(false);
    }
  }

  async function openSecondRound() {
    setPreview(null);
    setPreviewLoading(true);
    secondRound.onOpen();
    try {
      setPreview(await api<Preview>(`/admin/second-round/finalists`));
    } catch {
      setPreview(null);
    } finally {
      setPreviewLoading(false);
    }
  }

  async function startSecondRound() {
    secondRound.onClose();
    setBusy(true);
    setMsg(null);
    try {
      const r = await api<{ finalists: number; judgesAssigned: number }>(`/admin/second-round/start`, { method: "POST" });
      setMsg(
        `Second round open: ${r.finalists} finalists promoted` +
          (r.judgesAssigned === 0 ? ". ⚠ No judges are assigned to the grand final yet — add them in Assignments." : ` to ${r.judgesAssigned} assigned judge(s).`)
      );
      setRound(2);
    } catch (e: any) {
      setMsg("Could not start the second round. " + e.message);
    } finally {
      setBusy(false);
    }
  }

  const medalColor = (rank: number) => (rank === 1 ? "badge-warning" : rank === 2 ? "badge-neutral" : rank === 3 ? "badge-accent" : "badge-ghost");

  return (
    <div className="space-y-5">
      <div className="flex flex-wrap items-center justify-between gap-3">
        <h1 className="text-2xl font-bold text-primary">Results — Round {round}</h1>
        <div className="flex items-center gap-2">
          <div className="join">
            <button className={`btn btn-sm join-item ${round === 1 ? "btn-primary" : "btn-ghost"}`} onClick={() => setRound(1)}>Round 1</button>
            <button className={`btn btn-sm join-item ${round === 2 ? "btn-primary" : "btn-ghost"}`} onClick={() => setRound(2)}>Round 2</button>
          </div>
          {isAdmin && <Button color="secondary" size="sm" isLoading={busy} onPress={compute}>Compute results</Button>}
          {isAdmin && data.length > 0 && <Button variant="light" size="sm" isLoading={busy} onPress={clearConfirm.onOpen}>Clear round {round}</Button>}
          {isAdmin && <Button color="warning" size="sm" isLoading={busy} onPress={openSecondRound}>Run second round</Button>}
        </div>
      </div>

      {msg && <div className="alert alert-info text-sm">{msg}</div>}
      {!isAdmin && (
        <p className="text-sm text-base-content/60">
          Viewing published results. <Link href="/login" className="link">Admin login</Link> to compute.
        </p>
      )}

      {data.length === 0 && <p className="text-base-content/60">No results yet for this round.</p>}

      <div className="grid gap-6 md:grid-cols-2">
        {data.map((c) => (
          <div key={c.category.id} className="card bg-base-100 shadow">
            <div className="card-body gap-0 p-6">
              <h2 className="card-title mb-4 border-b border-base-300/60 pb-3 text-base">{c.category.name}</h2>
              <ul className="divide-y divide-base-300/40">
                {c.winners.slice(0, 3).map((w) => (
                  <li key={w.exhibitor.id} className="flex items-center justify-between gap-3 py-3">
                    <span className="flex items-center gap-3">
                      {w.rank <= 3 && <GemPyramid size={28} variant={w.rank === 1 ? "gold" : w.rank === 2 ? "white" : "orange"} />}
                      <span className={`badge ${medalColor(w.rank)}`}>{w.medal}</span>
                      <span className="leading-snug">{w.exhibitor.companyName}</span>
                    </span>
                    <span className="font-mono text-sm tabular-nums text-base-content/80">{w.average.toFixed(2)}</span>
                  </li>
                ))}
              </ul>
            </div>
          </div>
        ))}
      </div>

      <Modal isOpen={clearConfirm.isOpen} onOpenChange={clearConfirm.onOpenChange} backdrop="blur">
        <ModalContent>
          {(onClose) => (
            <>
              <ModalHeader>Clear Round {round} results?</ModalHeader>
              <ModalBody>
                <p className="text-sm text-base-content/80">
                  This removes the published rankings for <b>Round {round}</b> only.
                </p>
                <p className="text-sm text-base-content/60">
                  Judges&apos; scores and submissions are <b>not</b> affected — pressing <b>Compute results</b> will
                  rebuild the exact same rankings. Use this to reverse an accidental compute.
                </p>
              </ModalBody>
              <ModalFooter>
                <Button variant="light" onPress={onClose}>Cancel</Button>
                <Button color="danger" isLoading={busy} onPress={clearResults}>Clear Round {round}</Button>
              </ModalFooter>
            </>
          )}
        </ModalContent>
      </Modal>

      <Modal isOpen={secondRound.isOpen} onOpenChange={secondRound.onOpenChange} backdrop="blur" size="2xl">
        <ModalContent>
          {(onClose) => {
            const noFinalists = !previewLoading && (preview?.finalists.length ?? 0) === 0;
            const noJudges = !previewLoading && !!preview && preview.judgesAssigned === 0;
            return (
              <>
                <ModalHeader>Start the grand final?</ModalHeader>
                <ModalBody>
                  <p className="text-sm text-base-content/80">
                    This takes the <b>winner of each category</b> and enters them into the final round
                    to decide the overall champion. Judges assigned to the grand final start scoring round 2.
                  </p>

                  {previewLoading && (
                    <div className="flex items-center gap-2 py-2 text-sm text-base-content/60">
                      <span className="loading loading-spinner loading-sm" /> Checking finalists…
                    </div>
                  )}

                  {!previewLoading && preview && (
                    <div className="rounded-lg border border-base-300 bg-base-200/40 p-3 text-sm">
                      <div className="flex items-center justify-between">
                        <span>Finalists to promote</span>
                        <span className="badge badge-primary">{preview.finalists.length}</span>
                      </div>
                      <div className="mt-1 flex items-center justify-between">
                        <span>Judges assigned to the grand final</span>
                        <span className={`badge ${preview.judgesAssigned === 0 ? "badge-warning" : "badge-success"}`}>{preview.judgesAssigned}</span>
                      </div>
                      {preview.finalists.length > 0 && (
                        <ul className="mt-2 max-h-40 space-y-0.5 overflow-y-auto text-xs text-base-content/70">
                          {preview.finalists.map((f) => (
                            <li key={f.exhibitorId} className="flex justify-between gap-3">
                              <span className="truncate">{f.companyName}</span>
                              <span className="shrink-0 text-base-content/40">{f.sourceCategory}</span>
                            </li>
                          ))}
                        </ul>
                      )}
                    </div>
                  )}

                  {noFinalists && (
                    <div className="alert alert-warning text-sm">
                      <span>No category winners yet. Click <b>Compute results</b> on Round 1 first — there&apos;s nothing to promote.</span>
                    </div>
                  )}

                  {noJudges && !noFinalists && (
                    <div className="alert alert-warning text-sm">
                      <span>⚠ No judges are assigned to the grand final yet. You can still open the round now and assign them on the <b>Assignments</b> page — finalists appear for them immediately.</span>
                    </div>
                  )}
                </ModalBody>
                <ModalFooter>
                  <Button variant="light" onPress={onClose}>Cancel</Button>
                  <Button color="warning" isLoading={busy} isDisabled={previewLoading || noFinalists} onPress={startSecondRound}>
                    Start grand final
                  </Button>
                </ModalFooter>
              </>
            );
          }}
        </ModalContent>
      </Modal>
    </div>
  );
}
