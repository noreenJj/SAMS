"use client";

import { useEffect, useState } from "react";
import Link from "next/link";
import { Button } from "@heroui/react";
import { api, getUser } from "../../../lib/api";

type Exhibitor = {
  id: string;
  companyName: string;
  standLocation?: string;
  source: string;
  category?: { name: string; group: string };
};

export default function AdminExhibitorsPage() {
  const [list, setList] = useState<Exhibitor[]>([]);
  const [isAdmin, setIsAdmin] = useState(false);
  const [configured, setConfigured] = useState<boolean | null>(null);
  const [busy, setBusy] = useState(false);
  const [msg, setMsg] = useState<{ type: "success" | "error" | "info"; text: string } | null>(null);

  function load() {
    api<Exhibitor[]>("/exhibitors").then(setList).catch(() => setList([]));
  }

  useEffect(() => {
    setIsAdmin(getUser()?.role === "ADMIN");
    api<{ configured: boolean }>("/admin/sync/status").then((r) => setConfigured(r.configured)).catch(() => setConfigured(null));
    load();
  }, []);

  async function sync() {
    setBusy(true);
    setMsg(null);
    try {
      const r = await api<any>("/admin/sync/exhibitors", { method: "POST" });
      let text = `Synced from SAMS: ${r.created} added, ${r.updated} updated, ${r.fetched} confirmed exhibitors found.`;
      if (r.skippedNoCategory > 0) text += ` ${r.skippedNoCategory} skipped (no matching category: ${r.unmatchedCategories.join(", ")}).`;
      setMsg({ type: "success", text });
      load();
    } catch (e: any) {
      setMsg({ type: "error", text: "Sync failed. " + e.message });
    } finally {
      setBusy(false);
    }
  }

  if (!isAdmin)
    return (
      <div className="alert alert-warning">
        Admin only. <Link href="/login" className="link ml-2">Log in as admin</Link>
      </div>
    );

  return (
    <div className="space-y-5">
      <div className="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h1 className="text-2xl font-bold text-primary">Exhibitors</h1>
          <p className="text-sm text-base-content/60">Pulled from SAMS — confirmed for judging in the active event.</p>
        </div>
        <Button color="primary" isLoading={busy} onPress={sync} isDisabled={configured === false}>
          Sync from SAMS
        </Button>
      </div>

      {configured === false && (
        <div className="alert alert-warning text-sm">
          SAMS is not connected. Set <code>SAMS_DATABASE_URL</code> in <code>apps/api/.env</code> and restart the API.
        </div>
      )}
      {msg && <div className={`alert ${msg.type === "success" ? "alert-success" : msg.type === "error" ? "alert-error" : "alert-info"} text-sm`}>{msg.text}</div>}

      <div className="stats shadow">
        <div className="stat">
          <div className="stat-title">Total exhibitors</div>
          <div className="stat-value text-primary">{list.length}</div>
        </div>
        <div className="stat">
          <div className="stat-title">From SAMS</div>
          <div className="stat-value">{list.filter((e) => e.source === "SAMS").length}</div>
        </div>
      </div>

      <div className="card bg-base-100 shadow">
        <div className="card-body">
          <div className="overflow-x-auto">
            <table className="table">
              <thead>
                <tr>
                  <th>Company</th>
                  <th>Category</th>
                  <th>Stand</th>
                  <th>Source</th>
                </tr>
              </thead>
              <tbody>
                {list.map((e) => (
                  <tr key={e.id}>
                    <td className="font-medium">{e.companyName}</td>
                    <td className="text-sm">{e.category?.name || "—"}</td>
                    <td className="text-sm text-base-content/60">{e.standLocation || "—"}</td>
                    <td><span className={`badge ${e.source === "SAMS" ? "badge-primary" : "badge-ghost"}`}>{e.source}</span></td>
                  </tr>
                ))}
                {list.length === 0 && (
                  <tr><td colSpan={4} className="text-center text-base-content/50">No exhibitors yet. Click “Sync from SAMS”.</td></tr>
                )}
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  );
}
