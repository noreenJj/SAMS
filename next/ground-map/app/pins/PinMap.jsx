"use client";

import { useEffect, useMemo, useState } from "react";
import MapCanvas from "../components/MapCanvas";
import MapControls from "../components/MapControls";
import { useRoads } from "../lib/useRoads";
import { adaptZones } from "../lib/published";
import { boxOf } from "../lib/geo";

// The map inside SAMS' waypoint page (/admin/live-map, opened with ?pins=1).
// That page owns the pins and saves them; the two talk with postMessage:
//   page -> map: { type: "ground-pins", pins, active, placing, fly }
//   map -> page: { type: "ground-pins-ready" | "ground-pin-move" | "ground-pin-click" | "ground-map-click", ... }
const tell = (msg) => window.parent.postMessage(msg, window.location.origin);

export default function PinMap({ map }) {
  const zones = useMemo(() => adaptZones(map), [map]);
  const colors = useMemo(() => new Map(Object.entries(map.amenityColors || {})), [map]);
  const labels = useMemo(() => new Map(zones.filter((z) => z.label).map((z) => [z.id, z.label])), [zones]);
  const { roads, dims } = useRoads();
  const [threeD, setThreeD] = useState(false);
  const [zoomBy, setZoomBy] = useState(null);
  const [focus, setFocus] = useState({ box: null, n: 0 });
  const [state, setState] = useState({ pins: [], active: null, placing: null });

  const flyTo = (points) => { if (points.length) setFocus((f) => ({ box: boxOf(points), n: f.n + 1 })); };
  const showAll = () => flyTo(zones.filter((z) => !/^(road|route)/i.test(z.name)).flatMap((z) => z.polygon || []));

  useEffect(() => {
    const onMessage = (e) => {
      if (e.origin !== window.location.origin || e.source !== window.parent || e.data?.type !== "ground-pins") return;
      setState({ pins: e.data.pins || [], active: e.data.active ?? null, placing: e.data.placing || null });
      const p = e.data.fly != null && (e.data.pins || []).find((x) => x.id === e.data.fly);
      if (p) flyTo([[p.x - 300, p.y - 300], [p.x + 300, p.y + 300]]);
    };
    window.addEventListener("message", onMessage);
    const t = setTimeout(() => { showAll(); tell({ type: "ground-pins-ready" }); }, 60);
    return () => { clearTimeout(t); window.removeEventListener("message", onMessage); };
  }, [zones]); // eslint-disable-line react-hooks/exhaustive-deps

  return (
    <div className="relative h-dvh w-full overflow-hidden bg-vbg">
      <div className="absolute inset-0 flex">
        <MapCanvas fill mode="view" dims={dims} roadsInner={roads} zones={zones} hideRoads threeD={threeD}
          amenityColors={colors} labelPositions={labels} focusBox={focus.box} focusNonce={focus.n} zoomBy={zoomBy}
          inset={{ left: 0, bottom: 0 }} pins={state.pins} activePin={state.active} crosshair={!!state.placing}
          onPinClick={(id) => tell({ type: "ground-pin-click", id })}
          onPinMove={(id, [x, y]) => {
            setState((s) => ({ ...s, pins: s.pins.map((p) => (p.id === id ? { ...p, x, y } : p)) }));
            tell({ type: "ground-pin-move", id, x, y });
          }}
          onMapClick={([x, y]) => tell({ type: "ground-map-click", x, y })} />
      </div>
      {state.placing && (
        <p role="status" className="absolute left-3 top-3 z-10 max-w-[70%] rounded-xl bg-amber-300 px-4 py-2.5 text-sm font-medium text-black shadow-lg">
          Click the map where {state.placing} is.
        </p>
      )}
      <div className="absolute right-3 top-3 z-10">
        <MapControls onZoom={setZoomBy} onShowAll={showAll} threeD={threeD} onThreeD={() => setThreeD((v) => !v)} />
      </div>
    </div>
  );
}
