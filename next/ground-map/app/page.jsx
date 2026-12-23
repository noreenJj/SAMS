"use client";

import dynamic from "next/dynamic";
import { useCallback, useEffect, useState } from "react";
import { loadMap, lock } from "./lib/api";
import Viewer from "./viewer/Viewer";
import PinMap from "./pins/PinMap";

// Only people who unlock editing download the editor.
const Editor = dynamic(() => import("./editor/Editor"), { ssr: false });

export default function Page() {
  const [data, setData] = useState(null);
  const [error, setError] = useState("");
  const [notice, setNotice] = useState("");

  const load = useCallback(async () => {
    try { setData(await loadMap()); setError(""); }
    catch (e) { setError(e.message); }
  }, []);
  useEffect(() => { load(); }, [load]);

  const editing = !!data?.editing_until;
  useEffect(() => {
    if (!editing) return;
    const onLocked = () => { setNotice("Editing was locked. Unlock it again to continue."); load(); };
    window.addEventListener("ground-map-locked", onLocked);
    return () => window.removeEventListener("ground-map-locked", onLocked);
  }, [editing, load]);

  if (!data) {
    return (
      <div className="h-dvh grid place-items-center bg-vbg text-white/80 p-6 text-center">
        {error
          ? <div className="flex flex-col gap-3 items-center"><p>The map could not be loaded.</p>
              <button onClick={load} className="rounded-lg bg-vcyan px-4 py-2 font-semibold text-vbg">Try again</button></div>
          : <p>Loading the map…</p>}
      </div>
    );
  }
  // SAMS' waypoint page shows the map with its own pins
  if (new URLSearchParams(window.location.search).has("pins")) return <PinMap map={data.map} />;
  if (editing) {
    return <Editor data={data} onFinish={async () => { try { await lock(); } catch { /* it runs out by itself */ } setNotice(""); await load(); }} />;
  }
  return <Viewer data={data} notice={notice} onUnlocked={() => { setNotice(""); load(); }} />;
}
