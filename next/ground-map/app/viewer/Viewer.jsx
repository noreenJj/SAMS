"use client";

import { useEffect, useMemo, useRef, useState } from "react";
import MapCanvas from "../components/MapCanvas";
import ConfirmTyping from "../components/ConfirmTyping";
import MapControls from "../components/MapControls";
import { useRoads } from "../lib/useRoads";
import { unlock } from "../lib/api";
import { boxOf, centroid } from "../lib/geo";
import { nearestNode, shortestPath } from "../lib/navgraph";
import { adaptNavGraph, adaptZones, placesFrom } from "../lib/published";

const WALK_M_PER_MIN = 70; // relaxed walking pace in a crowd
const KINDS = [
  ["gate", "Gates"], ["toilet", "Toilets"], ["atm", "ATMs"], ["food / cafeteria", "Food"],
  ["information", "Information"], ["first aid", "First aid"], ["police post", "Police"],
  ["water point", "Water"], ["public parking", "Parking"], ["vip parking", "VIP parking"],
];
const PANEL_W = 352;

const shapes = (p) => p.zones.map((z) => z.polygon);
const label = (p) => (p.code ? `${p.code} ${p.title}` : p.near ? `${p.title} near ${p.near}` : p.title);

function matches(p, q) {
  const hay = `${p.code} ${p.code.replace(".", "")} ${p.title} ${p.kind} ${(p.zone.tags || []).join(" ")}`.toLowerCase();
  return q.toLowerCase().split(/\s+/).filter(Boolean).every((w) => hay.includes(w));
}

function PlaceRow({ place, color, onClick }) {
  return (
    <button onClick={onClick} className="w-full min-h-11 flex items-center gap-3 px-4 py-2 text-left hover:bg-white/5 focus-visible:bg-white/10 focus:outline-none">
      <span className="w-2.5 h-2.5 rounded-sm shrink-0" style={{ background: color }} />
      <span className="flex-1 text-sm text-white/90">
        {place.title}{place.near && <span className="block text-xs text-white/55">near {place.near}</span>}
      </span>
      {place.code && <span className="text-xs text-white/50 tabular-nums">{place.code}</span>}
    </button>
  );
}

// Text field that suggests places, used for both ends of a route
function PlaceField({ name, value, places, colorOf, onPick }) {
  const [text, setText] = useState(null); // null = show the chosen place
  const found = text ? places.filter((p) => matches(p, text)).slice(0, 6) : [];
  return (
    <div>
      <label className="flex items-center gap-3 rounded-lg border border-white/15 bg-black/25 px-3 focus-within:border-vcyan">
        <span className="w-9 text-xs text-white/60">{name}</span>
        <input value={text ?? (value ? label(value) : "")} placeholder="Choose a place"
          onFocus={(e) => e.target.select()} onChange={(e) => setText(e.target.value)}
          onBlur={() => setTimeout(() => setText(null), 200)}
          onKeyDown={(e) => { if (e.key === "Enter" && found[0]) { onPick(found[0]); setText(null); e.target.blur(); } }}
          className="flex-1 min-w-0 bg-transparent py-3 text-base sm:text-sm text-white placeholder:text-white/40 focus:outline-none" />
      </label>
      {text && (
        <div className="mt-1 rounded-lg border border-white/10 bg-vsurf overflow-hidden">
          {found.map((p) => <PlaceRow key={p.id} place={p} color={colorOf(p.zone)} onClick={() => { onPick(p); setText(null); }} />)}
          {!found.length && <p className="px-4 py-3 text-sm text-white/60">No place with that name.</p>}
        </div>
      )}
    </div>
  );
}

export default function Viewer({ data, notice, onUnlocked }) {
  const { map } = data;
  const zones = useMemo(() => adaptZones(map), [map]);
  const places = useMemo(() => placesFrom(zones, new Set(Object.keys(map.amenityColors || {}))), [zones, map]);
  const navGraph = useMemo(() => adaptNavGraph(map.navGraph), [map]);
  const colors = useMemo(() => new Map(Object.entries(map.amenityColors || {})), [map]);
  const labels = useMemo(() => new Map(zones.filter((z) => z.label).map((z) => [z.id, z.label])), [zones]);
  const colorOf = (z) => colors.get((z.kind || z.name || "").trim().toLowerCase()) || "#2ee06a";
  const chips = useMemo(() => KINDS
    .map(([kind, name]) => ({ kind, name, list: places.filter((p) => p.kind === kind) }))
    .filter((c) => c.list.length), [places]); // eslint-disable-line react-hooks/exhaustive-deps

  const { roads, dims } = useRoads();
  const [phone, setPhone] = useState(false);
  const [open, setOpen] = useState(true);        // the phone's list, hidden to show more map
  const [query, setQuery] = useState("");
  const [kind, setKind] = useState(null);
  const [selected, setSelected] = useState(null);
  const [route, setRoute] = useState(null);      // { from, to }
  const [threeD, setThreeD] = useState(false);
  const [zoomBy, setZoomBy] = useState(null);
  const [focus, setFocus] = useState({ box: null, n: 0 });
  const [unlocking, setUnlocking] = useState(false);
  const [herePin, setHerePin] = useState([]);
  const here = useRef(null);                     // where the scanned QR code is

  const flyTo = (list) => {
    const pts = list.flat();
    if (pts.length) setFocus((f) => ({ box: boxOf(pts), n: f.n + 1 }));
  };
  const showAll = () => flyTo(places.flatMap(shapes));

  useEffect(() => {
    const mq = window.matchMedia("(max-width: 767px)");
    const set = () => setPhone(mq.matches);
    set(); mq.addEventListener("change", set);
    return () => mq.removeEventListener("change", set);
  }, []);

  // first view: the scanned place, else the whole ground
  useEffect(() => {
    const t = setTimeout(() => {
      const q = new URLSearchParams(window.location.search);
      const name = (q.get("place") || "").trim();
      const at = (q.get("at") || "").split(",").map(Number);
      let p = name && places.find((x) => x.title.toLowerCase() === name.toLowerCase());
      if (at.length === 2 && at.every(Number.isFinite)) { // the pin's exact spot, set in /admin/live-map
        const [x, y] = at, zone = { id: "here", name: "", polygon: [[x - 5, y - 5], [x + 5, y - 5], [x + 5, y + 5], [x - 5, y + 5]] };
        p = { id: "here", code: "", title: name || "This spot", kind: "", zone, zones: [zone] };
        setHerePin([{ id: "here", x, y, color: "#22d3ee", label: "You are here" }]);
      }
      if (p) { here.current = p; choose(p); } else showAll();
    }, 60);
    return () => clearTimeout(t);
  }, [places]); // eslint-disable-line react-hooks/exhaustive-deps

  function choose(p) {
    setSelected(p); setRoute(null); setOpen(true);
    flyTo(shapes(p));
  }
  function clear() { setSelected(null); setRoute(null); }
  function pickKind(c) {
    const off = kind === c.kind;
    clear(); setQuery(""); setKind(off ? null : c.kind);
    if (off) showAll(); else flyTo(c.list.flatMap(shapes));
  }

  const result = useMemo(() => {
    if (!route?.from || !route?.to || !navGraph) return null;
    const [a, b] = [route.from, route.to].map((p) => nearestNode(navGraph, centroid(p.zone.polygon)));
    return a.id === b.id ? { nodes: [a.id], dist: 0 } : shortestPath(navGraph, a.id, b.id);
  }, [route, navGraph]);
  useEffect(() => {
    if (!result) return;
    flyTo([result.nodes.map((i) => [navGraph.nodes[i].x, navGraph.nodes[i].y]), ...shapes(route.from), ...shapes(route.to)]);
  }, [result]); // eslint-disable-line react-hooks/exhaustive-deps

  function directions() {
    if (selected.id === here.current?.id) { setRoute({ from: selected, to: null }); return; }
    const gate = places.find((p) => /main gate/i.test(p.title)) || places.find((p) => p.kind === "gate");
    const from = [here.current, gate].find((p) => p && p.id !== selected.id) || null;
    setRoute({ from, to: selected });
  }

  const listed = query ? places.filter((p) => matches(p, query)) : kind ? chips.find((c) => c.kind === kind)?.list || [] : places.filter((p) => !p.kind); // services have their own buttons
  const lit = route ? [route.from, route.to] : selected ? [selected] : kind ? listed : [];

  const panel = (
    <>
      {route ? (
        <div className="p-4 flex flex-col gap-3 overflow-auto">
          <div className="flex items-center justify-between">
            <h2 className="text-base font-semibold text-white">Directions</h2>
            <button onClick={() => { setRoute(null); if (selected) flyTo(shapes(selected)); }} className="rounded-lg px-3 py-2 text-sm text-white/75 hover:bg-white/10">Close</button>
          </div>
          <PlaceField name="From" value={route.from} places={places} colorOf={colorOf} onPick={(p) => setRoute((r) => ({ ...r, from: p }))} />
          <PlaceField name="To" value={route.to} places={places} colorOf={colorOf} onPick={(p) => setRoute((r) => ({ ...r, to: p }))} />
          {result && (result.dist > 0 ? (
            <p className="text-white">
              <b className="text-2xl font-semibold tabular-nums">{Math.max(1, Math.round(result.dist / WALK_M_PER_MIN))} min</b>
              <span className="ml-2 text-sm text-white/65">walk, about {Math.max(10, Math.round(result.dist / 10) * 10)} m</span>
            </p>
          ) : <p className="text-sm text-white/80">These two places are next to each other.</p>)}
          {result?.crossesBuilding && <p className="text-sm text-amber-300">Part of this way has no marked road. Follow the signs on the ground.</p>}
          {route.from && route.to && !result && <p className="text-sm text-amber-300">No walking route is marked between these places.</p>}
        </div>
      ) : selected ? (
        <div className="p-4 flex flex-col gap-3">
          <div className="flex items-start gap-3">
            <span className="mt-1.5 w-3 h-3 rounded-sm shrink-0" style={{ background: colorOf(selected.zone) }} />
            <div className="flex-1">
              <h2 className="text-lg leading-snug font-semibold text-white">{selected.title}</h2>
              {selected.code && <p className="text-sm text-white/60">Building {selected.code}</p>}
              {selected.near && <p className="text-sm text-white/60">Near {selected.near}</p>}
              {here.current?.id === selected.id && <p className="text-sm text-vcyan">You are here</p>}
            </div>
          </div>
          <div className="flex gap-2">
            {navGraph && <button onClick={directions} className="flex-1 rounded-lg bg-vcyan py-3 text-sm font-semibold text-vbg">Directions</button>}
            <button onClick={clear} className="flex-1 rounded-lg border border-white/15 py-3 text-sm text-white/85 hover:bg-white/10">All places</button>
          </div>
        </div>
      ) : (
        <>
          <div className="p-3 flex flex-col gap-3">
            <input type="search" value={query} onFocus={() => setOpen(true)} onChange={(e) => { setQuery(e.target.value); setKind(null); setOpen(true); }}
              onKeyDown={(e) => { if (e.key === "Enter" && listed[0] && query) choose(listed[0]); }}
              placeholder="Search a hall, pavilion or service" aria-label="Search the map"
              className="w-full rounded-lg border border-white/15 bg-black/25 px-3.5 py-3 text-base sm:text-sm text-white placeholder:text-white/50 focus:border-vcyan focus:outline-none" />
            <div className="flex flex-wrap gap-1.5">
              {chips.map((c) => (
                <button key={c.kind} onClick={() => pickKind(c)} aria-pressed={kind === c.kind}
                  className={`rounded-full border px-3 py-1.5 text-xs ${kind === c.kind ? "border-vcyan bg-vcyan text-vbg font-semibold" : "border-white/15 text-white/80 hover:bg-white/10"}`}>
                  {c.name} <span className="tabular-nums opacity-70">{c.list.length}</span>
                </button>
              ))}
            </div>
          </div>
          {open && (
            <div className="flex-1 min-h-0 overflow-auto border-t border-white/10 py-1">
              {listed.map((p) => <PlaceRow key={p.id} place={p} color={colorOf(p.zone)} onClick={() => choose(p)} />)}
              {!listed.length && <p className="px-4 py-6 text-sm text-white/65">Nothing on the map matches “{query}”. Try a building number such as B.2.</p>}
            </div>
          )}
        </>
      )}
    </>
  );

  return (
    <div className="relative h-dvh w-full overflow-hidden bg-vbg">
      <div className="absolute inset-0 flex">
        <MapCanvas fill mode="view" dims={dims} roadsInner={roads} zones={zones} hideRoads threeD={threeD}
          selectedZoneId={selected?.id} highlightIds={new Set(lit.filter(Boolean).flatMap((p) => p.zones.map((z) => z.id)))}
          amenityColors={colors} labelPositions={labels} navGraph={navGraph} routePath={result?.nodes.length > 1 ? result.nodes : null}
          focusBox={focus.box} focusNonce={focus.n} zoomBy={zoomBy} pins={herePin}
          inset={phone ? { left: 0, bottom: open ? 330 : 130 } : { left: PANEL_W + 16, bottom: 0 }}
          onZoneClick={(z) => { const p = places.find((x) => x.zones.some((y) => y.id === z.id)); if (p) choose(p); }}
          onSelectZone={() => { if (!route) clear(); if (phone) setOpen(false); }} />
      </div>

      <aside style={phone ? { maxHeight: open ? 330 : 130 } : { width: PANEL_W }}
        className={`absolute z-20 flex flex-col overflow-hidden border border-white/10 bg-vsurf shadow-2xl ${phone ? "inset-x-0 bottom-0 rounded-t-2xl" : "left-3 top-3 max-h-[calc(100%-24px)] rounded-2xl"}`}>
        {phone && (
          <button onClick={() => setOpen((v) => !v)} aria-label={open ? "Show more map" : "Show the list"} className="h-7 shrink-0 grid place-items-center">
            <span className="h-1 w-10 rounded-full bg-white/30" />
          </button>
        )}
        {!phone && (
          <header className="px-4 pt-4 pb-1">
            <h1 className="text-lg font-semibold text-white">Sabasaba ground map</h1>
          </header>
        )}
        {panel}
      </aside>

      <div className="absolute right-3 top-3 z-10 flex flex-col items-end gap-2">
        {data.can_edit && !phone && (
          <button onClick={() => setUnlocking(true)} className="rounded-xl border border-white/10 bg-vsurf/95 px-4 py-2.5 text-sm font-medium text-white/90 shadow-lg hover:bg-vsurf2">Edit map</button>
        )}
        {data.edit_key_missing && !phone && (
          <p className="max-w-64 rounded-xl border border-white/10 bg-vsurf/95 px-3 py-2 text-xs text-white/70">Editing is off: VARLECON_ADMIN_KEY is not set on this server.</p>
        )}
        {notice && <p role="status" className="max-w-64 rounded-xl bg-amber-300 px-3 py-2 text-sm text-black">{notice}</p>}
        <MapControls onZoom={setZoomBy} onShowAll={showAll} threeD={threeD} onThreeD={() => setThreeD((v) => !v)} />
      </div>

      {unlocking && (
        <ConfirmTyping title="Edit the ground map?" phrase={data.edit_phrase} action="Start editing"
          onConfirm={async (text) => { await unlock(text); onUnlocked(); }} onClose={() => setUnlocking(false)}>
          <p>This map also guides visitors in the wayfinder app. Each change is saved to its data straight away, under your name.</p>
          <p>Visitors see your changes only after you publish. Editing locks again after 30 minutes without a change.</p>
        </ConfirmTyping>
      )}
    </div>
  );
}
