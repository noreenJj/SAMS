"use client";

import { useEffect, useState } from "react";
import Link from "next/link";
import { Button, Modal, ModalContent, ModalHeader, ModalBody, ModalFooter, useDisclosure } from "@heroui/react";
import { api, getUser } from "../../../lib/api";

type Winner = { rank: number; average: number; medal: string; exhibitor: { id: string; companyName: string; standLocation?: string } };
type CategoryResult = { category: { id: string; name: string; group: string }; winners: Winner[] };

export default function ResultsPage() {
  const [data, setData] = useState<CategoryResult[]>([]);
  const [round, setRound] = useState(1);
  const [isAdmin, setIsAdmin] = useState(false);
  const [msg, setMsg] = useState<string | null>(null);
  const [busy, setBusy] = useState(false);
  const secondRound = useDisclosure();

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
          {isAdmin && <Button color="warning" size="sm" isLoading={busy} onPress={secondRound.onOpen}>Run second round</Button>}
        </div>
      </div>

      {msg && <div className="alert alert-info text-sm">{msg}</div>}
      {!isAdmin && (
        <p className="text-sm text-base-content/60">
          Viewing published results. <Link href="/login" className="link">Admin login</Link> to compute.
        </p>
      )}

      {data.length === 0 && <p className="text-base-content/60">No results yet for this round.</p>}

      <div className="grid gap-4 md:grid-cols-2">
        {data.map((c) => (
          <div key={c.category.id} className="card bg-base-100 shadow">
            <div className="card-body">
              <h2 className="card-title text-base">{c.category.name}</h2>
              <ul className="space-y-1">
                {c.winners.slice(0, 3).map((w) => (
                  <li key={w.exhibitor.id} className="flex items-center justify-between">
                    <span className="flex items-center gap-2">
                      <span className={`badge ${medalColor(w.rank)}`}>{w.medal}</span>
                      {w.exhibitor.companyName}
                    </span>
                    <span className="font-mono text-sm">{w.average.toFixed(2)}</span>
                  </li>
                ))}
              </ul>
            </div>
          </div>
        ))}
      </div>

      <Modal isOpen={secondRound.isOpen} onOpenChange={secondRound.onOpenChange} backdrop="blur">
        <ModalContent>
          {(onClose) => (
            <>
              <ModalHeader>Open the second round?</ModalHeader>
              <ModalBody>
                <p className="text-sm text-base-content/80">
                  This promotes each ordinary category&apos;s <b>first-winner</b> into the grand final and
                  lets judges assigned to it start scoring round 2.
                </p>
                <p className="text-sm text-base-content/60">
                  Make sure round-1 results are computed and judges are assigned to the grand final first.
                </p>
              </ModalBody>
              <ModalFooter>
                <Button variant="light" onPress={onClose}>Cancel</Button>
                <Button color="warning" isLoading={busy} onPress={startSecondRound}>Open second round</Button>
              </ModalFooter>
            </>
          )}
        </ModalContent>
      </Modal>
    </div>
  );
}
