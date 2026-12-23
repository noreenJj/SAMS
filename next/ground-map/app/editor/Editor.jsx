"use client";

import { useEffect, useMemo, useRef, useState } from "react";
import { Button } from "@heroui/react";
import MapCanvas from "../components/MapCanvas";
import { computeNavGraph, shortestPath, nearestNode } from "../lib/navgraph";
import { getJSON, postJSON, putJSON, del } from "../lib/api";
import { BASE_PATH } from "../lib/base";
import { editorSeed } from "../lib/published";
import ConfirmTyping from "../components/ConfirmTyping";
import {
  computeAlpha, normCal, pixelToMetres, metresToPixel,
  centroid, pixelToUtm, utmDistance, headingDeg, zigzagAlongPolyline, pointsAlongPolyline,
} from "../lib/geo";

const VENUE_SLUG = "saba-saba";
// iBeacon major every beacon in this venue broadcasts (physical units are all
// provisioned as major 1). Zones keep their own per-zone major for grouping.
const BEACON_MAJOR = 1;
const MODES = ["zones", "beacons", "edges", "calibrate", "settings"];

// GET a collection, treating 404 (empty collection on this backend) as []. Other errors rethrow.
async function getList(path) {
  try { return (await getJSON(path)) || []; }
  catch (e) { if (String(e.message).includes("404")) return []; throw e; }
}

// Controlled edge-length field: shows the current length, applies live as you
// type (debounced) and on Enter/blur, and re-syncs from geometry when the shape
// changes elsewhere — but never while you're actively editing it.
function EdgeLengthInput({ value, onApply, onFocusEdge, onBlurEdge }) {
  const [text, setText] = useState(value);
  const editing = useRef(false);
  const timer = useRef(null);
  useEffect(() => { if (!editing.current) setText(value); }, [value]);
  useEffect(() => () => clearTimeout(timer.current), []);
  const apply = (v) => { const n = Number(v); if (n > 0) onApply(n); };
  return (
    <input
      type="number" step="0.1" min="0" value={text}
      onFocus={() => { editing.current = true; onFocusEdge && onFocusEdge(); }}
      onChange={(e) => {
        const v = e.target.value;
        setText(v);
        clearTimeout(timer.current);
        timer.current = setTimeout(() => apply(v), 350); // live preview as you type
      }}
      onKeyDown={(e) => { if (e.key === "Enter") { clearTimeout(timer.current); apply(e.currentTarget.value); e.currentTarget.blur(); } }}
      onBlur={(e) => { editing.current = false; clearTimeout(timer.current); apply(e.currentTarget.value); onBlurEdge && onBlurEdge(); }}
      className="w-20 bg-vsurf2 border border-vborder rounded px-2 py-1 text-xs text-vtext focus:outline-none focus:border-vcyan/50"
    />
  );
}

// Plain labelled input — HeroUI's <Input> floating label overlaps the value in
// this setup, so we use a simple label-above-field instead.
function Field({ label, value, onChange, type = "text", placeholder, className }) {
  return (
    <div className={`flex flex-col gap-1 ${className || ""}`}>
      {label ? <label className="text-xs text-vsub">{label}</label> : null}
      <input
        type={type}
        value={value ?? ""}
        placeholder={placeholder}
        onChange={(e) => onChange(e.target.value)}
        className="w-full bg-vsurf2 border border-vborder rounded px-2.5 py-1.5 text-sm text-vtext placeholder:text-neutral-600 focus:outline-none focus:border-vcyan/50"
      />
    </div>
  );
}

function majorFromGroup(group) {
  if (!group) return 1;
  const c = group.trim().toUpperCase().charCodeAt(0);
  return c >= 65 && c <= 90 ? c - 64 : 1;
}

// The real logo (PNG), with the inline SVG mark as a fallback — mirrors the
// varlecon.com navbar.
function VarleconLogo() {
  return (
    <div className="relative h-9">
      <img
        src={`${BASE_PATH}/logo-full.png`}
        alt="Varlecon"
        className="h-9 w-auto object-contain"
        onError={(e) => {
          e.currentTarget.style.display = "none";
          const sib = e.currentTarget.nextElementSibling;
          if (sib) sib.style.display = "block";
        }}
      />
      <span style={{ display: "none" }}><VarleconMark /></span>
    </div>
  );
}

// Inline SVG fallback (cyan "V" check + wordmark).
function VarleconMark() {
  return (
    <svg width="128" height="33" viewBox="0 0 148 38" fill="none" aria-label="Varlecon">
      <defs>
        <linearGradient id="logo-vg" x1="0" y1="0" x2="1" y2="1">
          <stop stopColor="#00E5F5" /><stop offset="1" stopColor="#0077A8" />
        </linearGradient>
        <linearGradient id="logo-ug" x1="0" y1="0" x2="1" y2="0">
          <stop stopColor="#E8841A" /><stop offset="1" stopColor="#d02045" />
        </linearGradient>
      </defs>
      <path d="M4 6 L13 26 L26 2" stroke="url(#logo-vg)" strokeWidth="5" strokeLinecap="round" strokeLinejoin="round" fill="none" />
      <text x="32" y="27" fontFamily="var(--font-geist-sans), system-ui, sans-serif" fontSize="22" fontWeight="800" fill="#00C6DE">arlecon</text>
      <line x1="32" y1="33" x2="144" y2="33" stroke="url(#logo-ug)" strokeWidth="2.5" strokeLinecap="round" />
    </svg>
  );
}

// Floating glass tool button (shimmer sweep, scale/rotate, cyan-active).
function DockBtn({ active, disabled, onClick, title, children }) {
  return (
    <button onClick={onClick} disabled={disabled} title={title}
      className={`relative overflow-hidden p-2.5 rounded-full backdrop-blur-lg border bg-gradient-to-tr from-black/60 to-black/40 shadow-lg transition-all duration-300 ease-out group
        ${active
          ? "border-vcyan text-vcyan shadow-[0_0_18px_rgba(0,198,222,0.5)]"
          : "border-white/10 text-white hover:scale-110 hover:rotate-3 hover:border-vcyan/40 hover:shadow-2xl hover:shadow-vcyan/25"}
        active:scale-95 active:rotate-0 disabled:opacity-35 disabled:pointer-events-none`}>
      <span className="absolute inset-0 bg-gradient-to-r from-transparent via-white/15 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-out" />
      <span className="relative z-10 block w-5 h-5">{children}</span>
    </button>
  );
}

export default function Editor({ data, onFinish }) {
  const seed = useMemo(() => editorSeed(data.map), []); // eslint-disable-line react-hooks/exhaustive-deps
  // Unpublished colours and links in this browser count only while they build on the published version.
  const draftKey = (k) => `ground-map:${VENUE_SLUG}:${seed.version}:${k}`;
  const [confirming, setConfirming] = useState(null); // publish | delete
  const [pavilions, setPavilions] = useState([]);
  const [search, setSearch] = useState("");
  const [venueId, setVenueId] = useState(null);
  const [zones, setZones] = useState([]);
  const [cal, setCal] = useState(null);

  const [mode, setMode] = useState("zones");
  const [tool, setTool] = useState("select");     // select | pen
  const [snap, setSnap] = useState(true);
  const [grid, setGrid] = useState(false);          // measurement grid overlay
  const [showDims, setShowDims] = useState(false);  // per-edge metre labels
  const [threeD, setThreeD] = useState(false);      // extrude blocks into 2.5D buildings
  const [hideRoads, setHideRoads] = useState(false); // hide the drawn road overlays (persisted)
  useEffect(() => { try { if (localStorage.getItem("hideRoads") === "1") setHideRoads(true); } catch {} }, []);
  useEffect(() => { try { localStorage.setItem("hideRoads", hideRoads ? "1" : "0"); } catch {} }, [hideRoads]);
  const [tourSound, setTourSound] = useState(true); // play the beacon-scan sound while touring
  // persist the display overlay toggles (grid / dimensions / 3D / tour sound)
  useEffect(() => {
    try {
      const s = JSON.parse(localStorage.getItem("displayPrefs") || "{}");
      if (s.grid) setGrid(true); if (s.showDims) setShowDims(true); if (s.threeD) setThreeD(true);
      if (s.tourSound === false) setTourSound(false);
    } catch {}
  }, []);
  useEffect(() => { try { localStorage.setItem("displayPrefs", JSON.stringify({ grid, showDims, threeD, tourSound })); } catch {} }, [grid, showDims, threeD, tourSound]);
  // configurable default surface per category (kind) — overrides the built-in
  // fallback; per-zone surface still wins. Persisted.
  const [surfaceDefaults, setSurfaceDefaults] = useState({});
  useEffect(() => { try { const s = localStorage.getItem("surfaceDefaults"); if (s) setSurfaceDefaults(JSON.parse(s)); } catch {} }, []);
  function setSurfaceDefault(cat, surf) {
    setSurfaceDefaults((prev) => {
      const next = { ...prev };
      if (surf) next[cat] = surf; else delete next[cat];
      try { localStorage.setItem("surfaceDefaults", JSON.stringify(next)); } catch {}
      return next;
    });
  }
  const [manualMpu, setManualMpu] = useState(null); // quick scale: metres per unit (no GPS)
  const [scaleU, setScaleU] = useState("");
  const [scaleM, setScaleM] = useState("");
  const [view, setView] = useState({ zoom: 2.7, gridStep: 0, metresPerCell: null }); // live HUD
  const [focus, setFocus] = useState(false); // map-only (hide sidebars + toolbar)
  const [selectedZone, setSelectedZone] = useState(null);
  const [activeVertex, setActiveVertex] = useState(null);
  const [activeEdge, setActiveEdge] = useState(null); // {id, idx} — edge highlighted from panel hover
  const [labelPositions, setLabelPositions] = useState(new Map()); // zoneId -> [x,y] manual label spot
  const labelSaveTimers = useRef({});
  // persist a manual label position to the backend (debounced; published to the app).
  // pos === null clears it (back to auto/centroid).
  function saveLabelPos(id, pos) {
    clearTimeout(labelSaveTimers.current[id]);
    labelSaveTimers.current[id] = setTimeout(() => {
      putJSON(`zones/${id}`, pos ? { label_x: pos[0], label_y: pos[1] } : { label_x: null, label_y: null })
        .catch((e) => setStatus(`label save failed: ${e.message}`));
    }, 400);
  }
  function onLabelMove(id, pos) {
    setLabelPositions((m) => { const n = new Map(m); n.set(id, pos); return n; });
    saveLabelPos(id, pos);
  }
  // flush the save immediately when a label drag ends (don't wait for the debounce)
  function onLabelCommit(id, pos) {
    clearTimeout(labelSaveTimers.current[id]);
    setLabelPositions((m) => { const n = new Map(m); n.set(id, pos); return n; });
    putJSON(`zones/${id}`, pos ? { label_x: pos[0], label_y: pos[1] } : { label_x: null, label_y: null })
      .then(() => setStatus("Label position saved."))
      .catch((e) => setStatus(`label save failed: ${e.message}`));
  }
  function resetLabel(id) {
    setLabelPositions((m) => { const n = new Map(m); n.delete(id); return n; });
    saveLabelPos(id, null);
    setStatus("Label reset to automatic position.");
  }
  const [highlightIds, setHighlightIds] = useState(() => new Set()); // pulse these
  const [focusBox, setFocusBox] = useState(null);                    // fly-to box
  const [focusNonce, setFocusNonce] = useState(0);
  const [focusZoom, setFocusZoom] = useState(null);                  // exact zoom for the next fly (null = fit)
  // multi-instance tour: browse every instance of an amenity (toilets, gates…)
  const [focusGroup, setFocusGroup] = useState(null); // { label, ids: number[] }
  const [groupIdx, setGroupIdx] = useState(-1);       // toured instance (-1 = all)
  const [loopOn, setLoopOn] = useState(false);        // auto-cycle the tour
  // direction-aware fly-to SFX: whoosh-in on dive-in, whoosh-end on pull-out.
  // Called explicitly by the focus functions (NOT off focusNonce, which bumps
  // for both directions). (scan_sound is kept for the future beacon cue.)
  const whooshInRef = useRef(null);
  const whooshOutRef = useRef(null);
  function playWhoosh(dir) {
    try { whooshInRef.current?.pause(); } catch {}
    try { whooshOutRef.current?.pause(); } catch {}
    if (!tourSound) return;
    const ref = dir === "out" ? whooshOutRef : whooshInRef;
    if (!ref.current) { ref.current = new Audio(`${BASE_PATH}/zoom-whoosh-${dir}.mp3`); ref.current.volume = 0.5; }
    try { ref.current.currentTime = 0; ref.current.play().catch(() => {}); } catch {}
  }
  function stopWhoosh() { try { whooshInRef.current?.pause(); } catch {} try { whooshOutRef.current?.pause(); } catch {} }
  useEffect(() => () => stopWhoosh(), []);
  const [tourSpeed, setTourSpeed] = useState(1);      // 0.5× (slower) … 3× (faster)
  const groupIdxRef = useRef(-1);
  const focusGroupRef = useRef(null);
  const tourSpeedRef = useRef(1);

  // pen draft + naming for a new zone
  const [draft, setDraft] = useState([]);
  const [selected, setSelected] = useState(null); // pavilion
  const [zoneName, setZoneName] = useState("");
  const [major, setMajor] = useState(1);

  // autosave + history
  const [saveStatus, setSaveStatus] = useState("idle"); // idle|saving|saved|error
  const [undoStack, setUndoStack] = useState([]);
  const [redoStack, setRedoStack] = useState([]);

  // beacons / edges / calibration
  const [beacons, setBeacons] = useState([]);
  const [allBeacons, setAllBeacons] = useState(null);       // null = not loaded yet
  const [loadingAllBeacons, setLoadingAllBeacons] = useState(false);
  const [allBeaconFilter, setAllBeaconFilter] = useState("");
  const [pendingBeacon, setPendingBeacon] = useState(null);
  const [bForm, setBForm] = useState({ minor: "", label: "", mp: "-59" });
  const [editingBeacon, setEditingBeacon] = useState(null);            // id of beacon being edited inline
  const [eForm, setEForm] = useState({ minor: "", label: "", mp: "" }); // edit form values
  const [vtxBeacon, setVtxBeacon] = useState({ minor: "", label: "" }); // tag-a-road-vertex form
  const [autoLay, setAutoLay] = useState({ spacing: 15, stagger: 4, startMinor: 100, gaps: "", startOffset: 0 }); // auto-zigzag + measured-spacing beacon layout
  const [tagDraft, setTagDraft] = useState(null); // raw Tags-field text while typing (null = show canonical)
  const [navGraph, setNavGraph] = useState(null);      // built nav graph { nodes, edges }
  const [showNavGraph, setShowNavGraph] = useState(false);
  const [autoLinkM, setAutoLinkM] = useState(seed.autoLinkM);      // auto-bridge gap limit (metres) for disconnected roads
  const [manualLinks, setManualLinks] = useState(seed.links);  // hand-drawn connectors: [[ [x1,y1],[x2,y2] ], ...]
  const [linkMode, setLinkMode] = useState(false);     // click-two-nodes-to-connect mode
  const [linkPick, setLinkPick] = useState(null);      // first node picked in link mode
  const graphDataRef = useRef(null);                   // cached roads/beacons/buildings for fast rebuilds
  const [routeFrom, setRouteFrom] = useState("");      // node id of origin beacon
  const [routeTo, setRouteTo] = useState("");          // node id of destination beacon
  const [routeToZone, setRouteToZone] = useState("");  // zone id of destination (any pavilion)
  const [routePath, setRoutePath] = useState(null);    // [nodeId...] highlighted route
  const [edges, setEdges] = useState([]);
  const [edgeTo, setEdgeTo] = useState("");
  const [calibPts, setCalibPts] = useState([]);

  // vector roads base
  const [roadsInner, setRoadsInner] = useState("");
  const [dims, setDims] = useState({ w: 4902, h: 4641 });
  const [status, setStatus] = useState("");
  const [busy, setBusy] = useState(false);

  const zonesRef = useRef([]);
  const saveTimers = useRef({});
  useEffect(() => { zonesRef.current = zones; }, [zones]);
  useEffect(() => { groupIdxRef.current = groupIdx; }, [groupIdx]);
  useEffect(() => { focusGroupRef.current = focusGroup; }, [focusGroup]);
  useEffect(() => { tourSpeedRef.current = tourSpeed; }, [tourSpeed]);

  // ---------- boot ----------
  useEffect(() => {
    fetch(`${BASE_PATH}/pavilions.json`).then((r) => r.json())
      .then((d) => setPavilions([
        ...(d.amenities || []).map((a) => ({ ...a, repeatable: true })),
        ...(d.pavilions || []),
      ]))
      .catch((e) => setStatus(`catalog load failed: ${e.message}`));
    fetch(`${BASE_PATH}/roads.svg`).then((r) => r.text()).then((txt) => {
      const m = txt.match(/viewBox="([\d.\s-]+)"/);
      if (m) { const n = m[1].trim().split(/\s+/).map(Number); if (n.length === 4) setDims({ w: n[2], h: n[3] }); }
      setRoadsInner(txt.replace(/^[\s\S]*?<svg[^>]*>/, "").replace(/<\/svg>\s*$/, ""));
    }).catch(() => {});
  }, []);

  async function refreshAll() {
    try {
      const venues = await getJSON("venues");
      const v = (venues || []).find((x) => x.slug === VENUE_SLUG);
      if (!v) { setStatus(`venue "${VENUE_SLUG}" not found`); return; }
      setVenueId(v.id);
      const zs = (await getJSON(`venues/${v.id}/zones`)) || [];
      setZones(zs);
      const lp = new Map();
      for (const z of zs) if (z.label_x != null && z.label_y != null) lp.set(z.id, [z.label_x, z.label_y]);
      setLabelPositions(lp);
      try { setCal(normCal(await getJSON(`venues/${v.id}/calibration`))); } catch {}
    } catch (e) {
      setStatus(`API error: ${e.message}`);
    }
  }
  useEffect(() => { refreshAll(); }, []);

  const filtered = useMemo(() => {
    const q = search.trim().toLowerCase();
    return q ? pavilions.filter((p) => p.code.toLowerCase().includes(q) || p.name.toLowerCase().includes(q)) : pavilions;
  }, [pavilions, search]);
  const registeredMajors = useMemo(() => new Set(zones.map((z) => z.major)), [zones]);
  // per-amenity colours: default from the catalog, override via the swatch (persisted)
  const [colorOverrides, setColorOverrides] = useState(seed.colors);
  useEffect(() => {
    try { const s = localStorage.getItem(draftKey("colors")); if (s) setColorOverrides(JSON.parse(s)); } catch {}
  }, []);
  function effColor(p) { return amenityColors.get(p.name.toLowerCase()) || p.color || "#E879F9"; }
  function setAmenityColor(name, hex) {
    setColorOverrides((prev) => {
      const next = { ...prev, [name]: hex };
      try { localStorage.setItem(draftKey("colors"), JSON.stringify(next)); } catch {}
      return next;
    });
  }
  function clearColor(name) {
    setColorOverrides((prev) => {
      const next = { ...prev }; delete next[name]; delete next[name.toLowerCase()];
      try { localStorage.setItem(draftKey("colors"), JSON.stringify(next)); } catch {}
      return next;
    });
  }
  // colour map by lowercased name: amenity defaults/overrides PLUS any per-zone
  // override (e.g. admin buildings). Drives rendering and gets published.
  const amenityColors = useMemo(() => {
    const m = new Map();
    for (const p of pavilions) if (p.repeatable) m.set(p.name.toLowerCase(), colorOverrides[p.name] || p.color || "#E879F9");
    for (const [name, hex] of Object.entries(colorOverrides)) if (hex) m.set(name.toLowerCase(), hex);
    return m;
  }, [pavilions, colorOverrides]);

  // colour eyedropper: copy an exact colour from another zone, or pick any
  // pixel on screen (Chrome's native EyeDropper).
  const [eyedrop, setEyedrop] = useState(false);
  const [hasEyeDropper, setHasEyeDropper] = useState(false);
  useEffect(() => { setHasEyeDropper(typeof window !== "undefined" && !!window.EyeDropper); }, []);
  function zoneColor(z) { return (z && amenityColors.get(((z.kind || z.name) || "").trim().toLowerCase())) || "#2ee06a"; }
  function applyEyedrop(src) {
    if (selectedZone && src) {
      const col = zoneColor(src);
      setAmenityColor(selectedZone.name, col);
      setStatus(`Copied ${col} from “${src.name}”.`);
    }
    setEyedrop(false);
  }
  async function pickScreenColor() {
    if (!hasEyeDropper) { setStatus("Screen eyedropper not supported in this browser."); return; }
    try {
      const res = await new window.EyeDropper().open();
      if (selectedZone) { setAmenityColor(selectedZone.name, res.sRGBHex); setStatus(`Picked ${res.sRGBHex}.`); }
    } catch { /* cancelled */ }
  }
  // real-world metres per one map-unit. Prefer full UTM calibration; otherwise
  // fall back to the manual "quick scale" the user set. null = unknown (show "u").
  useEffect(() => {
    try { const s = localStorage.getItem("manualMpu"); if (s) setManualMpu(Number(s) || null); } catch {}
  }, []);
  const metresPerUnit = useMemo(() => {
    if (cal) {
      try {
        const a = pixelToUtm([0, 0], cal), b = pixelToUtm([1000, 0], cal);
        const d = utmDistance(a, b) / 1000;
        if (Number.isFinite(d) && d > 0) return d;
      } catch {}
    }
    return manualMpu;
  }, [cal, manualMpu]);

  // per-road/route length (units → metres) + venue total, for the Calibrate panel
  const [beaconSpacing, setBeaconSpacing] = useState(25);
  const roadStats = useMemo(() => {
    const list = zones
      .filter((z) => { const nm = (z.name || "").toLowerCase(); return nm.startsWith("road") || nm.startsWith("route"); })
      .map((z) => {
        const p = z.polygon || [];
        let u = 0;
        for (let i = 0; i < p.length - 1; i++) { const a = p[i], b = p[i + 1]; u += Math.hypot(b[0] - a[0], b[1] - a[1]); }
        return { id: z.id, name: z.name, units: u, m: metresPerUnit ? u * metresPerUnit : null };
      })
      .sort((a, b) => b.units - a.units);
    const totalU = list.reduce((s, r) => s + r.units, 0);
    return { list, totalU, totalM: metresPerUnit ? totalU * metresPerUnit : null };
  }, [zones, metresPerUnit]);
  const beaconsFor = (m) => (m != null ? Math.ceil(m / Math.max(5, beaconSpacing)) + 1 : 0);

  function applyScale(units, metres) {
    const u = Number(units), m = Number(metres);
    if (!(u > 0) || !(m > 0)) { setStatus("Enter positive units and metres."); return; }
    const v = m / u;
    setManualMpu(v);
    try { localStorage.setItem("manualMpu", String(v)); } catch {}
    setStatus(`Scale set: 1 u = ${v.toFixed(3)} m (≈ ${Math.round(v * 1000)} m per 1000 u).`);
  }
  function clearScale() {
    setManualMpu(null);
    try { localStorage.removeItem("manualMpu"); } catch {}
    setStatus("Quick scale cleared.");
  }
  const beaconsPx = useMemo(() => beacons.map((b) => ({
    ...b, _px: cal ? metresToPixel([b.x, b.y], cal).map(Math.round) : [b.x, b.y],
  })), [beacons, cal]);
  // live view of the selected zone (name/major/pts reflect edits immediately)
  const selZone = selectedZone ? (zones.find((z) => z.id === selectedZone.id) || selectedZone) : null;
  // reset the raw Tags text when switching zones (so it shows the new zone's tags)
  useEffect(() => { setTagDraft(null); }, [selectedZone?.id]);
  // map each vertex of the selected path to the beacon anchored on it (if any).
  // beacons are stored at the vertex coords, so we match by proximity (≤8px).
  const vertexBeacons = useMemo(() => {
    if (!selZone || !Array.isArray(selZone.polygon)) return [];
    return selZone.polygon.map((v) => {
      let best = null, bestD = Infinity;
      for (const b of beaconsPx) {
        const d = Math.hypot(b._px[0] - v[0], b._px[1] - v[1]);
        if (d < bestD) { bestD = d; best = b; }
      }
      return bestD <= 8 ? best : null;
    });
  }, [selZone, beaconsPx]);
  const taggedVertexSet = useMemo(
    () => new Set(vertexBeacons.map((b, i) => (b ? i : -1)).filter((i) => i >= 0)),
    [vertexBeacons]
  );

  // ---------- geometry: optimistic preview + debounced autosave ----------
  function setZonePoly(id, poly) { setZones((zs) => zs.map((z) => (z.id === id ? { ...z, polygon: poly } : z))); }
  function preview(id, poly) { setZonePoly(id, poly); }

  function scheduleSave(id) {
    setSaveStatus("saving");
    clearTimeout(saveTimers.current[id]);
    saveTimers.current[id] = setTimeout(async () => {
      // retry transient upstream blips (Contabo can be briefly slow) before
      // surfacing an error — so a hiccup self-heals instead of needing a manual retry
      for (let attempt = 1; attempt <= 4; attempt++) {
        const z = zonesRef.current.find((x) => x.id === id);
        if (!z) return;
        try {
          await putJSON(`zones/${id}`, { name: z.name, major: z.major, floor: z.floor ?? 0, polygon: z.polygon, kind: z.kind ?? null, z_order: z.z_order ?? 0, surface: z.surface ?? null, tags: z.tags ?? [] });
          setSaveStatus("saved");
          return;
        } catch (e) {
          if (attempt === 4) { setSaveStatus("error"); setStatus(`save failed after ${attempt} tries: ${e.message}`); }
          else { setStatus(`retrying save (${attempt})…`); await new Promise((r) => setTimeout(r, 600 * attempt)); }
        }
      }
    }, 500);
  }

  // twins = zones that share the exact same outline (same drawn shape, different
  // name/major). Keep their geometry in lockstep whenever one of them changes.
  function syncTwins(id, newPoly, matchPoly) {
    if (!matchPoly) return;
    const key = JSON.stringify(matchPoly);
    const twinIds = zonesRef.current
      .filter((z) => z.id !== id && Array.isArray(z.polygon) && JSON.stringify(z.polygon) === key)
      .map((z) => z.id);
    if (!twinIds.length) return;
    const set = new Set(twinIds);
    setZones((zs) => zs.map((z) => (set.has(z.id) ? { ...z, polygon: newPoly } : z)));
    twinIds.forEach((tid) => scheduleSave(tid));
  }

  function commit(id, finalPoly, prevPoly) {
    const prev = prevPoly || (zonesRef.current.find((z) => z.id === id) || {}).polygon;
    if (prev) setUndoStack((s) => [...s.slice(-80), { id, polygon: prev }]);
    setRedoStack([]);
    setZonePoly(id, finalPoly);
    scheduleSave(id);
    syncTwins(id, finalPoly, prev); // before this edit, twins shared `prev`
  }

  function undo() {
    setUndoStack((s) => {
      if (!s.length) return s;
      const last = s[s.length - 1];
      const cur = (zonesRef.current.find((z) => z.id === last.id) || {}).polygon;
      if (cur) setRedoStack((r) => [...r, { id: last.id, polygon: cur }]);
      setZonePoly(last.id, last.polygon);
      scheduleSave(last.id);
      syncTwins(last.id, last.polygon, cur);
      return s.slice(0, -1);
    });
  }
  function redo() {
    setRedoStack((s) => {
      if (!s.length) return s;
      const last = s[s.length - 1];
      const cur = (zonesRef.current.find((z) => z.id === last.id) || {}).polygon;
      if (cur) setUndoStack((u) => [...u, { id: last.id, polygon: cur }]);
      setZonePoly(last.id, last.polygon);
      scheduleSave(last.id);
      syncTwins(last.id, last.polygon, cur);
      return s.slice(0, -1);
    });
  }

  // ---------- pavilion select -> pen a new zone ----------
  function startNewTrace(p) {
    setSelected(p);
    setZoneName(nameForPavilion(p));
    setMajor(nextMajor());
    setMode("zones"); setTool("pen"); setDraft([]);
    setSelectedZone(null); setActiveVertex(null);
    setStatus(`Pen: click to outline ${p.code}; double-click or click the first point to close.`);
  }

  async function commitDraft(points) {
    if (!venueId) return;
    if (tool === "road" || tool === "route") {
      if (points.length < 2) return;
      const prefix = tool === "route" ? "Route" : "Road";
      setBusy(true);
      try {
        const n = zonesRef.current.filter((z) => (z.name || "").toLowerCase().startsWith(prefix.toLowerCase())).length + 1;
        const name = `${prefix} ${n}`;
        const mjr = nextMajor();
        const res = await postJSON(`venues/${venueId}/zones`, { name, major: mjr, floor: 0, polygon: points });
        setZones((zs) => [...zs, { id: res.id, name, major: mjr, floor: 0, polygon: points }]);
        setDraft([]); setTool("select"); setSaveStatus("saved"); setStatus(`Saved "${name}".`);
      } catch (e) { setSaveStatus("error"); setStatus(`${prefix.toLowerCase()} create failed: ${e.message}`); }
      finally { setBusy(false); }
      return;
    }
    if (points.length < 3) return;
    const name = (zoneName || (selected ? `${selected.code} — ${selected.name}` : "Zone")).trim();
    setBusy(true);
    try {
      const mjr = safeMajor(Number(major));
      const res = await postJSON(`venues/${venueId}/zones`, { name, major: mjr, floor: 0, polygon: points });
      const z = { id: res.id, name, major: mjr, floor: 0, polygon: points };
      setZones((zs) => [...zs, z]);
      setSelectedZone(z); setDraft([]); setTool("select"); setSaveStatus("saved");
      setStatus(`Created "${name}". Select tool: drag to refine.`);
    } catch (e) { setSaveStatus("error"); setStatus(`create failed: ${e.message}`); }
    finally { setBusy(false); }
  }

  // ---------- selection ----------
  function selectZoneById(id) {
    setHighlightIds(new Set());                 // map interaction clears the sidebar pulse
    setFocusGroup(null); setLoopOn(false); setGroupIdx(-1); // and closes the instance tour
    if (id == null) {
      if (selectedZone || focusGroup) playWhoosh("out"); // deselect = zoom-focus-out cue
      setSelectedZone(null); setActiveVertex(null); return;
    }
    const z = zonesRef.current.find((x) => x.id === id);
    if (z) {
      setSelectedZone(z);
      const nm = (z.name || "").toLowerCase();
      const isPath = nm.startsWith("road") || nm.startsWith("route");
      // load beacons for beacons/edges tabs, and for paths so vertex anchors show in Zones tab
      if (mode === "beacons" || mode === "edges" || isPath) loadZoneDetails(z);
    }
  }
  async function loadZoneDetails(zone) {
    try {
      setBeacons(await getList(`zones/${zone.id}/beacons`));
      setEdges(await getList(`zones/${zone.id}/edges`));
    } catch (e) { setStatus(`load zone failed: ${e.message}`); }
  }
  async function deleteZone() {
    if (!selectedZone) return;
    setBusy(true);
    try {
      await del(`zones/${selectedZone.id}`);
      setZones((zs) => zs.filter((z) => z.id !== selectedZone.id));
      setSelectedZone(null); setActiveVertex(null);
      setStatus("Zone deleted.");
    } catch (e) { setStatus(`delete failed: ${e.message}`); }
    finally { setBusy(false); }
  }

  // smallest unused major (majors must be unique per venue — beacon group id)
  function nextMajor() {
    const used = new Set(zonesRef.current.map((z) => z.major));
    let m = 1; while (used.has(m)) m++; return m;
  }
  function safeMajor(m) {
    return (!m || zonesRef.current.some((z) => z.major === m)) ? nextMajor() : m;
  }

  // other zones sharing this zone's exact outline (its twin pavilions)
  function twinsOf(z) {
    if (!z || !Array.isArray(z.polygon) || z.polygon.length < 3) return [];
    const key = JSON.stringify(z.polygon);
    return zones.filter((x) => x.id !== z.id && Array.isArray(x.polygon) && JSON.stringify(x.polygon) === key);
  }

  // suggest the next label by bumping a trailing number (D.3 → D.4, A.10 → A.11),
  // skipping any already taken. Falls back to the same name if there's no number.
  function nextLabel(name) {
    const m = String(name || "").match(/^(.*?)(\d+)\s*$/);
    if (!m) return name || "";
    const prefix = m[1];
    const used = new Set(zonesRef.current.map((z) => String(z.name || "")));
    let n = parseInt(m[2], 10) + 1;
    while (used.has(`${prefix}${n}`)) n++;
    return `${prefix}${n}`;
  }

  // z-order: paint stacking that persists and publishes (higher = front)
  function setZOrderValue(id, nz) {
    setZones((zs) => zs.map((z) => (z.id === id ? { ...z, z_order: nz } : z)));
    putJSON(`zones/${id}`, { z_order: nz }).catch((e) => setStatus(`reorder save failed: ${e.message}`));
  }
  function bringToFront(zone) {
    if (!zone) return;
    const max = Math.max(0, ...zonesRef.current.map((z) => z.z_order || 0));
    setZOrderValue(zone.id, max + 1);
    setStatus(`“${zone.name || "zone"}” brought to front.`);
  }
  function sendToBack(zone) {
    if (!zone) return;
    const min = Math.min(0, ...zonesRef.current.map((z) => z.z_order || 0));
    setZOrderValue(zone.id, min - 1);
    setStatus(`“${zone.name || "zone"}” sent to back.`);
  }

  // apply a surface to EVERY zone sharing this zone's kind (category-wide, but
  // fully your choice — writes the per-zone surface field on each, so it persists
  // and publishes). null surface = back to the category default.
  function applySurfaceToKind(z) {
    const kind = (z.kind || "").trim().toLowerCase();
    if (!kind) { setStatus("Set this zone's Kind first to apply a surface category-wide."); return; }
    const surf = z.surface || null;
    const matches = zonesRef.current.filter((x) => (x.kind || "").trim().toLowerCase() === kind);
    matches.forEach((m) => updateZoneMeta(m.id, { surface: surf }));
    setStatus(`Set ${matches.length} “${z.kind}” zone${matches.length > 1 ? "s" : ""} to ${surf || "Auto"}.`);
  }

  // create a second pavilion on the SAME outline (own name/major), drawn once.
  async function addTwin(z) {
    if (!z || !Array.isArray(z.polygon) || z.polygon.length < 3) return;
    if (!venueId) { setStatus("Venue not loaded yet."); return; }
    const mjr = nextMajor();
    const poly = z.polygon.map((p) => [...p]);
    const name = nextLabel(z.name);
    try {
      const res = await postJSON(`venues/${venueId}/zones`, { name, major: mjr, floor: z.floor ?? 0, polygon: poly });
      const twin = { id: res.id, name, major: mjr, floor: z.floor ?? 0, polygon: poly };
      setZones((zs) => [...zs, twin]);
      setSelectedZone(twin);
      setActiveVertex(null);
      bakeLabelFan([z, twin]); // pin both labels to exact spots so the app matches
      setStatus(`Twin “${name || "(unnamed)"}” added (major ${mjr}) — outline linked to “${z.name}”. Edit the name if needed.`);
    } catch (e) { setStatus(`twin failed: ${e.message}`); }
  }

  // Bake explicit label positions for a group of twins (zones sharing an
  // outline) as fixed world coordinates, so the published app renders them in
  // exactly these spots instead of approximating with its own runtime fan.
  // Fans them horizontally across the shape, centred on the polygon centroid.
  function bakeLabelFan(group) {
    const valid = (group || []).filter((z) => z && Array.isArray(z.polygon) && z.polygon.length >= 3);
    const n = valid.length;
    if (!n) return;
    const poly = valid[0].polygon;
    const c = poly.reduce((a, p) => [a[0] + p[0], a[1] + p[1]], [0, 0]).map((v) => v / poly.length);
    const xs = poly.map((p) => p[0]);
    const w = Math.max(...xs) - Math.min(...xs);
    const spacing = n > 1 ? w / (n + 1) : 0;
    const ordered = valid.slice().sort((a, b) => a.major - b.major);
    ordered.forEach((zone, i) => {
      const pos = [
        Math.round((c[0] + (i - (n - 1) / 2) * spacing) * 100) / 100,
        Math.round(c[1] * 100) / 100,
      ];
      setLabelPositions((m) => { const nn = new Map(m); nn.set(zone.id, pos); return nn; });
      saveLabelPos(zone.id, pos);
    });
    setStatus(`Pinned ${n} label${n > 1 ? "s" : ""} — the app will show them here exactly.`);
  }

  // break a twin off its shared outline: nudge it so it's no longer identical
  // (geometry is what links twins), making it an independent, draggable pavilion.
  function unlinkTwin(z) {
    if (!z || !Array.isArray(z.polygon)) return;
    if (!twinsOf(z).length) { setStatus("This pavilion isn’t twinned."); return; }
    const xs = z.polygon.map((p) => p[0]), ys = z.polygon.map((p) => p[1]);
    const span = Math.max(Math.max(...xs) - Math.min(...xs), Math.max(...ys) - Math.min(...ys));
    const off = Math.max(6, Math.round(span * 0.06 * 1000) / 1000);
    const moved = z.polygon.map((p) => [p[0] + off, p[1] + off]);
    setUndoStack((s) => [...s.slice(-80), { id: z.id, polygon: z.polygon }]); // undo re-links
    setRedoStack([]);
    setZonePoly(z.id, moved); // direct update — do NOT syncTwins (this is the break)
    scheduleSave(z.id);
    setStatus(`“${z.name || "(unnamed)"}” unlinked — now independent. Drag it to its own spot.`);
  }

  // delete one polygon vertex (closed shapes keep ≥3 points; roads/routes ≥2)
  function deleteVertex(id, idx) {
    const z = zonesRef.current.find((x) => x.id === id);
    if (!z || !Array.isArray(z.polygon)) return;
    const nm = (z.name || "").toLowerCase();
    const min = (nm.startsWith("road") || nm.startsWith("route")) ? 2 : 3;
    if (z.polygon.length <= min) { setStatus(`Needs at least ${min} points — delete the whole zone instead.`); return; }
    commit(id, z.polygon.filter((_, i) => i !== idx), z.polygon);
    if (activeVertex && activeVertex.id === id && activeVertex.idx === idx) setActiveVertex(null);
    setStatus("Point deleted.");
  }

  // set an edge to an exact length (metres if scaled, else units) by sliding the
  // far endpoint along the edge's current direction. Adjacent edge follows.
  function setEdgeLength(id, i, value) {
    const z = zonesRef.current.find((x) => x.id === id);
    if (!z || !Array.isArray(z.polygon)) return;
    const target = Number(value);
    if (!(target > 0)) return;
    const n = z.polygon.length;
    const a = z.polygon[i], b = z.polygon[(i + 1) % n];
    const dx = b[0] - a[0], dy = b[1] - a[1];
    const len = Math.hypot(dx, dy);
    if (len < 1e-6) return;
    const curVal = metresPerUnit ? len * metresPerUnit : len;
    if (Math.abs(target - curVal) < 1e-4) return; // already at this length
    const targetU = metresPerUnit ? target / metresPerUnit : target;
    // keep fractional precision — rounding to whole units swallowed sub-unit
    // moves (a 0.1 m tweak is < half a unit here), so the edge never changed
    const f = (x) => Math.round(x * 1000) / 1000;
    const nb = [f(a[0] + (dx / len) * targetU), f(a[1] + (dy / len) * targetU)];
    const poly = z.polygon.map((p, idx) => (idx === (i + 1) % n ? nb : p));
    commit(id, poly, z.polygon);
    setStatus(`Edge ${i + 1} set to ${target}${metresPerUnit ? " m" : " u"}.`);
  }

  // edit a zone's name/major (autosaved like geometry)
  function updateZoneMeta(id, patch) {
    // Renaming away from an amenity name? Lock in its kind first, so e.g. a gate
    // renamed "Mwenge Gate" stays a gate (teal + grouped) without an extra step.
    if (patch.name != null && patch.kind === undefined) {
      const z0 = zonesRef.current.find((x) => x.id === id);
      if (z0 && !z0.kind) {
        const cur = (z0.name || "").trim().toLowerCase();
        const amen = pavilions.find((p) => p.repeatable && p.name.trim().toLowerCase() === cur);
        if (amen) patch = { ...patch, kind: amen.name.trim().toLowerCase() };
      }
    }
    setZones((zs) => zs.map((z) => (z.id === id ? { ...z, ...patch } : z)));
    setSelectedZone((s) => (s && s.id === id ? { ...s, ...patch } : s));
    // guard: a duplicate major violates the DB unique constraint (500). Update
    // the field locally so typing works, but don't save until it's unique.
    if (patch.major != null) {
      const m = Number(patch.major);
      if (zonesRef.current.some((z) => z.id !== id && z.major === m)) {
        setSaveStatus("error");
        setStatus(`Major ${m} is already used by another zone — pick a unique value to save.`);
        return;
      }
    }
    scheduleSave(id);
  }

  // amenities (toilets, gates…) repeat — same name on each (only major is unique).
  function nameForPavilion(p) {
    return p.repeatable ? p.name : `${p.code} — ${p.name}`;
  }

  // zones on the map that match a catalog entry (an amenity matches every
  // instance of its name; a pavilion matches its "CODE — Name").
  function matchingZones(p) {
    const zs = zonesRef.current;
    if (p.repeatable) {
      const t = p.name.trim().toLowerCase();
      // match by kind (preferred) OR exact name (legacy zones without a kind)
      return zs.filter((z) => (z.kind || "").trim().toLowerCase() === t || (z.name || "").trim().toLowerCase() === t);
    }
    const full = `${p.code} — ${p.name}`.toLowerCase();
    const codeSp = `${p.code.toLowerCase()} `;
    return zs.filter((z) => {
      const n = (z.name || "").trim().toLowerCase();
      return n === full || n === p.code.toLowerCase() || n.startsWith(codeSp);
    });
  }
  function bboxOf(list) {
    let a = Infinity, b = Infinity, c = -Infinity, d = -Infinity;
    for (const z of list) for (const pt of (z.polygon || [])) {
      a = Math.min(a, pt[0]); b = Math.min(b, pt[1]); c = Math.max(c, pt[0]); d = Math.max(d, pt[1]);
    }
    return Number.isFinite(a) ? [a, b, c, d] : null;
  }
  function focusZones(list) {
    const box = bboxOf(list);
    if (!box) return;
    setHighlightIds(new Set(list.map((z) => z.id)));
    setFocusZoom(null);
    setFocusBox(box);
    setFocusNonce((n) => n + 1);
    playWhoosh(list.length > 1 ? "out" : "in"); // fit-many = pull out; one = dive in
  }
  function flyToOne(z) {
    const box = bboxOf([z]);
    if (!box) return;
    setFocusZoom(null);          // dive in: fit the instance snugly
    setFocusBox(box);
    setFocusNonce((n) => n + 1);
    playWhoosh("in");            // dive-in sound (zoom-whoosh-in.mp3)
  }
  // dive to a single beacon's exact pixel position (locks an exact zoom, centres on the point)
  function flyToBeacon(b, zoom = 3.5) {
    const p = b._px || (cal ? metresToPixel([b.x, b.y], cal).map(Math.round) : [b.x, b.y]);
    if (!Number.isFinite(p[0]) || !Number.isFinite(p[1])) return;
    setFocusZoom(zoom);
    setFocusBox([p[0], p[1], p[0], p[1]]); // zero-size box = a single point
    setFocusNonce((n) => n + 1);
    playWhoosh("in");
  }
  // pull back to the 2.7× overview centred on a zone — context before the dive
  function overviewOne(z) {
    const box = bboxOf([z]);
    if (!box) return;
    setFocusZoom(2.7);
    setFocusBox(box);
    setFocusNonce((n) => n + 1);
    playWhoosh("out");           // pull-back sound (zoom-whoosh-out.mp3)
  }

  // ---------- multi-instance tour (toilets, gates, …) ----------
  function openGroup(p, matches) {
    setFocusGroup({ label: p.name, ids: matches.map((z) => z.id) });
    setGroupIdx(-1);
    setLoopOn(false);
    focusZones(matches);                        // fit all + breathe all
  }
  function gotoInstance(i) {
    const g = focusGroupRef.current;
    if (!g || !g.ids.length) return;
    const n = ((i % g.ids.length) + g.ids.length) % g.ids.length; // wrap
    const z = zonesRef.current.find((x) => x.id === g.ids[n]);
    setGroupIdx(n);
    setHighlightIds(new Set(g.ids));            // keep the whole group breathing
    flyToOne(z);                                // smooth fly to this one
  }
  function stepInstance(delta) {
    gotoInstance(groupIdxRef.current < 0 ? (delta > 0 ? 0 : -1) : groupIdxRef.current + delta);
  }
  function showAllInstances() {
    const g = focusGroupRef.current;
    if (!g) return;
    setGroupIdx(-1);
    focusZones(zonesRef.current.filter((z) => g.ids.includes(z.id)));
  }
  function closeGroup() {
    setFocusGroup(null); setGroupIdx(-1); setLoopOn(false); setHighlightIds(new Set());
    playWhoosh("out"); // zoom-focus-out cue
  }
  // auto-cycle: for each instance, pull back to the 2.7× overview for a beat so
  // its surroundings read clearly, then zoom in; dwell, then on to the next.
  useEffect(() => {
    if (!loopOn || !focusGroup || focusGroup.ids.length < 2) return;
    let alive = true;
    let timer;
    const OVERVIEW_MS = 1300; // hold the wide shot before diving
    const DWELL_MS = 1700;    // linger on the focused instance
    function cycle() {
      if (!alive) return;
      const g = focusGroupRef.current;
      if (!g || !g.ids.length) return;
      const next = ((groupIdxRef.current < 0 ? -1 : groupIdxRef.current) + 1) % g.ids.length;
      const z = zonesRef.current.find((x) => x.id === g.ids[next]);
      setGroupIdx(next);
      setHighlightIds(new Set(g.ids));
      const sp = tourSpeedRef.current || 1; // read live so speed changes apply next phase
      overviewOne(z);                       // wide shot around the upcoming one
      timer = setTimeout(() => {
        if (!alive) return;
        flyToOne(z);                        // then dive in
        timer = setTimeout(cycle, DWELL_MS / sp);
      }, OVERVIEW_MS / sp);
    }
    timer = setTimeout(cycle, 250);         // kick off shortly after pressing Tour
    return () => { alive = false; clearTimeout(timer); };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [loopOn, focusGroup]);

  // catalog click: if the space is already on the map → fly to it + pulse (all
  // instances for amenities); else assign to the selected zone, else new trace.
  function catalogClick(p) {
    // A zone is selected → the intent is to ASSIGN this name to it (even if other
    // instances exist, e.g. mark the selected block as "Toilet").
    if (mode === "zones" && tool === "select" && selectedZone) {
      const name = nameForPavilion(p);
      // amenities carry a "kind" so colour/grouping survive a unique rename
      // (e.g. each gate keeps kind="gate" but can be named "Mwenge Gate").
      const patch = p.repeatable ? { name, kind: p.name.trim().toLowerCase() } : { name, kind: null };
      updateZoneMeta(selectedZone.id, patch);
      setStatus(p.repeatable
        ? `Marked selected zone as “${p.name}” — you can rename it uniquely; it stays a ${p.name}.`
        : `Assigned “${name}” → selected zone.`);
      return;
    }
    // Nothing selected → if it's already on the map, fly to it + pulse all instances.
    const matches = matchingZones(p);
    if (matches.length > 1) {
      openGroup(p, matches);                     // multiple → open the tour browser
      setStatus(`${matches.length}× “${p.name}” — tour them or pick one on the right.`);
      return;
    }
    if (matches.length === 1) {
      focusZones(matches);
      setStatus(`Focused “${matches[0].name}”.`);
      return;
    }
    // Not placed yet → start tracing a new one.
    startNewTrace(p);
  }

  // ---------- map clicks for beacons / calibrate ----------
  function onMapClick(c) {
    if (mode === "beacons") {
      if (!selectedZone) { setStatus("pick a zone first (click its polygon)"); return; }
      setPendingBeacon(c);
    } else if (mode === "calibrate") {
      setCalibPts((pts) => pts.length >= 2 ? pts : [...pts, { px: c, e: "", n: "" }]);
    }
  }

  // ---------- keyboard ----------
  useEffect(() => {
    function onKey(e) {
      const tag = (e.target.tagName || "").toLowerCase();
      if (tag === "input" || tag === "textarea" || tag === "select") return;
      const meta = e.metaKey || e.ctrlKey;
      if (meta && e.key.toLowerCase() === "z") { e.preventDefault(); e.shiftKey ? redo() : undo(); return; }
      if (meta && e.key.toLowerCase() === "y") { e.preventDefault(); redo(); return; }
      if (e.key === "v" || e.key === "V") { setTool("select"); return; }
      if (e.key === "p" || e.key === "P") { setTool("pen"); return; }
      if (e.key === "r" || e.key === "R") { setTool("road"); return; }
      if (e.key === "f" || e.key === "F") { setFocus((v) => !v); return; }
      if (e.key === "g" || e.key === "G") { setGrid((v) => !v); return; }
      if (e.key === "m" || e.key === "M") { setShowDims((v) => !v); return; }
      if (e.key === "Escape") { setDraft([]); setSelectedZone(null); setActiveVertex(null); setHighlightIds(new Set()); setFocusGroup(null); setLoopOn(false); playWhoosh("out"); return; }
      if (mode === "zones" && tool === "select") {
        if (activeVertex) {
          const z = zonesRef.current.find((x) => x.id === activeVertex.id);
          if (!z || !Array.isArray(z.polygon)) return;
          if (e.key === "Delete" || e.key === "Backspace") {
            const nm = (z.name || "").toLowerCase();
            const min = (nm.startsWith("road") || nm.startsWith("route")) ? 2 : 3;
            if (z.polygon.length > min) { e.preventDefault(); commit(z.id, z.polygon.filter((_, i) => i !== activeVertex.idx), z.polygon); setActiveVertex(null); }
            else { e.preventDefault(); setStatus(`Needs at least ${min} points — press Delete again to remove the whole ${nm.startsWith("road") ? "road" : nm.startsWith("route") ? "route" : "zone"}.`); setActiveVertex(null); }
            return;
          }
          const step = e.shiftKey ? 10 : 1; let dx = 0, dy = 0;
          if (e.key === "ArrowLeft") dx = -step; else if (e.key === "ArrowRight") dx = step;
          else if (e.key === "ArrowUp") dy = -step; else if (e.key === "ArrowDown") dy = step; else return;
          e.preventDefault();
          commit(z.id, z.polygon.map((p, i) => (i === activeVertex.idx ? [p[0] + dx, p[1] + dy] : p)), z.polygon);
          return;
        }
        // no vertex picked → Delete removes the whole selected zone/road/route
        if ((e.key === "Delete" || e.key === "Backspace") && selectedZone) { e.preventDefault(); setConfirming("delete"); return; }
      }
    }
    window.addEventListener("keydown", onKey);
    return () => window.removeEventListener("keydown", onKey);
  }, [mode, tool, activeVertex, selectedZone]);

  // ---------- beacons ----------
  async function addBeacon() {
    if (!selectedZone || !pendingBeacon) return;
    if (bForm.minor === "") { setStatus("enter a minor"); return; }
    const [x, y] = cal ? pixelToMetres(pendingBeacon, cal) : pendingBeacon;
    setBusy(true);
    try {
      await postJSON(`zones/${selectedZone.id}/beacons`, {
        // Beacons broadcast the VENUE major (1), not the zone's major — the zone
        // only anchors position/label. Using the zone major here made a beacon's
        // major change when it moved zones (and it never matched the physical
        // unit, which is provisioned as major 1).
        minor: Number(bForm.minor), major: BEACON_MAJOR, label: bForm.label,
        x, y, measured_power: Number(bForm.mp), is_calibrated: !!cal,
      });
      setStatus(cal ? `Beacon saved (${x.toFixed(1)}, ${y.toFixed(1)} m).` : "Beacon saved in PIXELS — calibrate for metres.");
      setPendingBeacon(null); setBForm({ minor: "", label: "", mp: "-59" });
      await loadZoneDetails(selectedZone);
    } catch (e) { setStatus(`beacon save failed: ${e.message}`); }
    finally { setBusy(false); }
  }
  async function removeBeacon(id) {
    setBeacons((bs) => bs.filter((b) => b.id !== id)); // optimistic: drop from map immediately
    setAllBeacons((all) => (all ? all.filter((b) => b.id !== id) : all));
    try { await del(`beacons/${id}`); setStatus("Beacon deleted."); }
    catch (e) { setStatus(`delete failed: ${e.message}`); if (selectedZone) await loadZoneDetails(selectedZone); }
  }
  // Load every beacon across all zones into one flat list (each tagged with its
  // owning zone) — so you can see/find all beacons without hunting zone-by-zone.
  async function loadAllBeacons() {
    setLoadingAllBeacons(true);
    try {
      const perZone = await Promise.all(
        zones.map(async (z) => (await getList(`zones/${z.id}/beacons`))
          .map((b) => ({ ...b, zoneId: z.id, zoneName: z.name, zoneMajor: z.major })))
      );
      const flat = perZone.flat().sort((a, b) => (a.minor ?? 0) - (b.minor ?? 0));
      setAllBeacons(flat);
      setStatus(`Loaded ${flat.length} beacons across ${zones.length} zones.`);
    } catch (e) { setStatus(`load all beacons failed: ${e.message}`); }
    finally { setLoadingAllBeacons(false); }
  }
  // open the inline editor for a beacon (minor / label / Tx@1m)
  function startEditBeacon(b) {
    setEditingBeacon(b.id);
    setEForm({ minor: String(b.minor ?? ""), label: b.label ?? "", mp: String(b.measured_power ?? -59) });
  }
  // save edited fields; position/major/calibration are preserved as-is
  async function saveBeaconEdit(b) {
    if (eForm.minor === "") { setStatus("enter a minor"); return; }
    setBusy(true);
    try {
      await putJSON(`beacons/${b.id}`, {
        minor: Number(eForm.minor), major: b.major, label: eForm.label,
        x: b.x, y: b.y, measured_power: Number(eForm.mp), is_calibrated: b.is_calibrated,
      });
      setStatus(`Beacon #${eForm.minor} updated.`);
      setEditingBeacon(null);
      if (selectedZone) await loadZoneDetails(selectedZone);
    } catch (e) { setStatus(`update failed: ${e.message}`); }
    finally { setBusy(false); }
  }
  // anchor a beacon on a specific vertex of a road/route (nav-graph anchor)
  async function tagVertexBeacon(zone, pixel, minor, label) {
    if (minor === "" || minor == null) { setStatus("enter a minor"); return; }
    const [x, y] = cal ? pixelToMetres(pixel, cal) : pixel;
    setBusy(true);
    try {
      await postJSON(`zones/${zone.id}/beacons`, {
        // Physical units all broadcast major 1 (the app matches by minor); the
        // zone's own `major` is just its group id, NOT the beacon's broadcast major.
        minor: Number(minor), major: BEACON_MAJOR, label: label || "",
        x, y, measured_power: -59, is_calibrated: !!cal,
      });
      setVtxBeacon({ minor: "", label: "" });
      setStatus(`Beacon #${minor} anchored on ${zone.name}.`);
      await loadZoneDetails(zone);
    } catch (e) { setStatus(`anchor failed: ${e.message}`); }
    finally { setBusy(false); }
  }
  // Auto-zigzag beacon layout: drop calibrated beacons along a road at even
  // spacing, staggered to alternating sides — the scalable way to place the E7
  // fleet. Each is created pre-calibrated (real x,y, is_calibrated) so a single
  // publish lights them up in both apps.
  const autoLayPreview = useMemo(() => {
    const nm = (selZone?.name || "").toLowerCase();
    const isPath = nm.startsWith("road") || nm.startsWith("route");
    if (!isPath || !metresPerUnit || !Array.isArray(selZone?.polygon)) return [];
    const stepPx = autoLay.spacing / metresPerUnit;
    const offPx = autoLay.stagger / metresPerUnit;
    return zigzagAlongPolyline(selZone.polygon, stepPx, offPx);
  }, [selZone, autoLay.spacing, autoLay.stagger, metresPerUnit]);

  // Measured spacing: you tape the gap (metres) between consecutive beacons;
  // cumulative sum → distance-along-road → projected onto the polyline. N gaps
  // place N+1 beacons (first at `startOffset` m from the road's start point).
  const measuredGaps = useMemo(
    () => String(autoLay.gaps || "").split(/[\s,]+/).map(Number).filter((n) => !isNaN(n) && n > 0),
    [autoLay.gaps]);
  const measuredPreview = useMemo(() => {
    const nm = (selZone?.name || "").toLowerCase();
    const isPath = nm.startsWith("road") || nm.startsWith("route");
    if (!isPath || !metresPerUnit || !Array.isArray(selZone?.polygon) || !measuredGaps.length) return [];
    const chainM = [Math.max(0, Number(autoLay.startOffset) || 0)];
    for (const g of measuredGaps) chainM.push(chainM[chainM.length - 1] + g);
    const cumPx = chainM.map((m) => m / metresPerUnit);
    const offPx = (Math.max(0, Number(autoLay.stagger) || 0)) / metresPerUnit;
    return pointsAlongPolyline(selZone.polygon, cumPx, offPx);
  }, [selZone, measuredGaps, autoLay.startOffset, autoLay.stagger, metresPerUnit]);

  // Shared placement: drop calibrated beacons at the given pixel points along a road.
  async function placeBeaconsAlong(road, pts, verb = "Placed") {
    if (!cal || !metresPerUnit) { setStatus("Calibrate the venue first (Calibrate tab)."); return; }
    if (!pts.length) { setStatus("Nothing to place."); return; }
    const start = Math.max(1, Number(autoLay.startMinor) || 100);
    if (start + pts.length - 1 > 299) {
      setStatus(`That would exceed minor 299 (registry cap). Lower the count or raise the road's coverage.`);
      return;
    }
    setBusy(true);
    let created = 0, minor = start;
    try {
      for (const px of pts) {
        const [x, y] = pixelToMetres(px, cal);
        await postJSON(`zones/${road.id}/beacons`, {
          minor, major: BEACON_MAJOR, label: `E7-${minor}`,
          x, y, measured_power: -62, is_calibrated: true,
        });
        created++; minor++;
      }
      setAutoLay((a) => ({ ...a, startMinor: minor })); // advance for the next road
      setStatus(`${verb} ${created} calibrated beacons along ${road.name}: minors ${start}–${minor - 1}. Publish to push.`);
      await loadZoneDetails(road);
    } catch (e) { setStatus(`beacon layout failed after ${created}: ${e.message}`); }
    finally { setBusy(false); }
  }
  const autoLayBeacons = (road) => placeBeaconsAlong(road, autoLayPreview, "Placed");
  const measuredLayBeacons = (road) => placeBeaconsAlong(road, measuredPreview, "Placed (measured)");
  // load hand-drawn links for this venue
  useEffect(() => {
    try { const s = localStorage.getItem(draftKey("links")); if (s) setManualLinks(JSON.parse(s) || []); } catch {}
  }, []);
  function saveLinks(next) {
    setManualLinks(next);
    try { localStorage.setItem(draftKey("links"), JSON.stringify(next)); } catch {}
  }
  const bridgePxFromM = (m) => (metresPerUnit ? m / metresPerUnit : m * 11);
  // gather roads/beacons/buildings once (async), caching for fast in-memory rebuilds
  async function gatherRoadData() {
    const roads = zones.filter((z) => {
      const nm = (z.name || "").toLowerCase();
      return Array.isArray(z.polygon) && z.polygon.length >= 2 && (nm.startsWith("road") || nm.startsWith("route"));
    });
    const allBeaconsPx = [];
    for (const road of roads) {
      const bs = await getList(`zones/${road.id}/beacons`);
      for (const b of bs) {
        const px = cal ? metresToPixel([b.x, b.y], cal).map(Math.round) : [b.x, b.y];
        allBeaconsPx.push({ ...b, _px: px });
      }
    }
    const buildings = zones.filter((z) => {
      const nm = (z.name || "").toLowerCase();
      return Array.isArray(z.polygon) && z.polygon.length >= 3 && !nm.startsWith("road") && !nm.startsWith("route");
    }).map((z) => z.polygon);
    const data = { roads, allBeaconsPx, buildings };
    graphDataRef.current = data;
    return data;
  }
  // pure: assemble graph from cached data + a bridge gap + hand-drawn links
  function buildFrom(data, bridgePx, links) {
    const weldPx = metresPerUnit ? Math.max(6, 8 / metresPerUnit) : 28; // ~8 m junction tolerance (was 4 m — too tight, left 5–8 m junctions unwelded → huge detours)
    const connectors = (links || []).map((lk, i) => ({ id: `ml${i}`, name: "route-link", manual: true, polygon: lk }));
    return computeNavGraph([...data.roads, ...connectors], data.allBeaconsPx, weldPx, metresPerUnit, data.buildings, bridgePx);
  }
  function statusFor(g, prefix = "Nav graph") {
    const tagged = g.nodes.filter((n) => n.beacon).length;
    const crossing = g.edges.filter((e) => e.crossesBuilding).length;
    const conn = g.components <= 1 ? "one connected network ✓" : `⚠ ${g.components} disconnected pieces`;
    setStatus(`${prefix}: ${g.nodes.length} nodes · ${g.edges.length} edges · ${tagged} beacons · ${g.bridges} auto-links · ${conn}${crossing ? ` · ${crossing} cross buildings` : ""}.`);
  }
  async function buildGraph() {
    setBusy(true);
    try {
      const data = await gatherRoadData();
      if (!data.roads.length) { setStatus("No roads/routes to build a graph from."); return; }
      const g = buildFrom(data, bridgePxFromM(autoLinkM), manualLinks);
      setNavGraph(g); setShowNavGraph(true); statusFor(g);
    } catch (e) { setStatus(`graph build failed: ${e.message}`); }
    finally { setBusy(false); }
  }
  // rebuild instantly from cached data (used after a hand-drawn link changes)
  function rebuildFast(links) {
    const data = graphDataRef.current;
    if (!data) { setStatus("Build the graph first."); return; }
    const g = buildFrom(data, bridgePxFromM(autoLinkM), links);
    setNavGraph(g); statusFor(g);
  }
  // auto-fit: raise the gap 5 m at a time until the graph is one connected network
  async function autoFitGraph() {
    setBusy(true);
    try {
      const data = await gatherRoadData();
      if (!data.roads.length) { setStatus("No roads/routes to build a graph from."); return; }
      let gapM = Math.max(autoLinkM, 5), g = null;
      for (let i = 0; i < 40; i++) {
        g = buildFrom(data, bridgePxFromM(gapM), manualLinks);
        if (g.components <= 1) break;
        gapM += 5;
      }
      setAutoLinkM(Math.round(gapM));
      setNavGraph(g); setShowNavGraph(true);
      if (g.components <= 1) statusFor(g, `Auto-fit connected at ${Math.round(gapM)} m`);
      else setStatus(`Auto-fit stopped at ${Math.round(gapM)} m — still ${g.components} pieces (gaps too large or blocked by buildings; link the rest by hand).`);
    } catch (e) { setStatus(`auto-fit failed: ${e.message}`); }
    finally { setBusy(false); }
  }
  // hand-link: click two graph nodes to connect them
  function onNavNodeClick(node) {
    if (!linkPick) { setLinkPick(node); setStatus(`Picked node — click another to link.`); return; }
    if (linkPick.id === node.id) { setLinkPick(null); return; }
    const next = [...manualLinks, [[linkPick.x, linkPick.y], [node.x, node.y]]];
    saveLinks(next); setLinkPick(null);
    rebuildFast(next);
  }
  function removeManualLink(i) {
    const next = manualLinks.filter((_, j) => j !== i);
    saveLinks(next); rebuildFast(next);
  }
  // shared serialisation of a built graph (used by export + publish)
  function navGraphDoc(g) {
    return {
      schema: "navgraph-1",
      venue: VENUE_SLUG,
      scale_m_per_unit: metresPerUnit || null,
      calibrated: !!cal,
      nodes: g.nodes.map((n) => ({
        id: n.id, x: Math.round(n.x), y: Math.round(n.y),
        m: cal ? pixelToMetres([n.x, n.y], cal).map((v) => +v.toFixed(2)) : null,
        beacon: n.beacon ? { major: n.beacon.major, minor: n.beacon.minor, label: n.beacon.label } : null,
      })),
      edges: g.edges.map((e) => ({
        a: e.a, b: e.b, dist_m: e.dist_m,
        kind: e.crossesBuilding ? "crosses" : e.manual ? "manual" : e.bridge ? "bridge" : "road",
      })),
    };
  }
  // Phase 3: export the nav graph as JSON for the AR app's routing engine
  function exportNavGraph() {
    if (!navGraph) { setStatus("Build the graph first."); return; }
    const doc = navGraphDoc(navGraph);
    try {
      const blob = new Blob([JSON.stringify(doc, null, 2)], { type: "application/json" });
      const url = URL.createObjectURL(blob);
      const a = document.createElement("a");
      a.href = url; a.download = `navgraph-${VENUE_SLUG}.json`;
      document.body.appendChild(a); a.click(); a.remove();
      URL.revokeObjectURL(url);
      setStatus(`Exported navgraph-${VENUE_SLUG}.json — ${doc.nodes.length} nodes · ${doc.edges.length} edges.`);
    } catch (e) { setStatus(`export failed: ${e.message}`); }
  }
  // preview the shortest route from an origin beacon to a destination.
  // toNodeId = a graph node id; toLabel = human name for the status line.
  function previewRoute(fromId, toNodeId, toLabel) {
    if (!navGraph) { setStatus("Build the graph first (Settings → Build & preview)."); return; }
    if (fromId === "" || toNodeId == null || toNodeId === "") { setStatus("Pick an origin beacon and a destination."); return; }
    const res = shortestPath(navGraph, Number(fromId), Number(toNodeId));
    if (!res) {
      setRoutePath(null);
      setStatus("No connected route — the roads may not be welded at the junction. Nudge those vertices together and rebuild.");
      return;
    }
    setRoutePath(res.nodes);
    setShowNavGraph(false); // isolate the route — show ONLY the origin→destination segment
    const fb = navGraph.nodes[Number(fromId)]?.beacon;
    const from = fb ? (fb.label || `#${fb.minor}`) : "?";
    const warn = res.crossesBuilding ? " · ⚠ crosses a building (no clear road — adjust road vertices)" : "";
    setStatus(`Route ${from} → ${toLabel}: ${res.dist.toFixed(1)} ${metresPerUnit ? "m" : "px"} · ${res.nodes.length} nodes${warn}.`);
  }
  // resolve which destination the user picked (a beacon node, or a zone snapped to its nearest node)
  function runRoutePreview() {
    if (!navGraph) { setStatus("Build the graph first."); return; }
    if (routeToZone !== "") {
      const z = zones.find((zz) => zz.id === Number(routeToZone));
      if (!z || !Array.isArray(z.polygon) || z.polygon.length < 3) { setStatus("Pick a valid destination zone."); return; }
      const node = nearestNode(navGraph, centroid(z.polygon));
      if (!node) { setStatus("No graph node near that zone."); return; }
      previewRoute(routeFrom, node.id, z.name);
    } else if (routeTo !== "") {
      const tb = navGraph.nodes[Number(routeTo)]?.beacon;
      previewRoute(routeFrom, routeTo, tb ? (tb.label || `#${tb.minor}`) : "destination");
    } else {
      setStatus("Pick a destination beacon or zone.");
    }
  }

  // ---------- edges ----------
  async function addEdge() {
    if (!selectedZone || !edgeTo) return;
    const toZone = zones.find((z) => String(z.id) === String(edgeTo));
    let distance_m = null, heading_deg = null;
    if (cal && toZone && Array.isArray(selectedZone.polygon) && Array.isArray(toZone.polygon)) {
      const a = pixelToUtm(centroid(selectedZone.polygon), cal);
      const b = pixelToUtm(centroid(toZone.polygon), cal);
      distance_m = Math.round(utmDistance(a, b) * 10) / 10;
      heading_deg = Math.round(headingDeg(a, b));
    }
    setBusy(true);
    try {
      await postJSON(`zones/${selectedZone.id}/edges`, { to_zone_id: Number(edgeTo), distance_m, heading_deg });
      setStatus(distance_m != null ? `Edge added (${distance_m} m, ${heading_deg}°).` : "Edge added.");
      setEdgeTo(""); await loadZoneDetails(selectedZone);
    } catch (e) { setStatus(`edge save failed: ${e.message}`); }
    finally { setBusy(false); }
  }
  async function removeEdge(id) { try { await del(`edges/${id}`); await loadZoneDetails(selectedZone); } catch (e) { setStatus(e.message); } }

  // ---------- calibration ----------
  function setCalibField(i, k2, v) { setCalibPts((pts) => pts.map((p, idx) => (idx === i ? { ...p, [k2]: v } : p))); }
  async function saveCalibration() {
    if (calibPts.length < 2) { setStatus("click two reference points"); return; }
    const [p1, p2] = calibPts;
    if ([p1.e, p1.n, p2.e, p2.n].some((v) => v === "" || isNaN(Number(v)))) { setStatus("fill UTM E/N for both"); return; }
    const a = computeAlpha(p1.px, { e: Number(p1.e), n: Number(p1.n) }, p2.px, { e: Number(p2.e), n: Number(p2.n) });
    if (!a) { setStatus("points must differ"); return; }
    setBusy(true);
    try { await putJSON(`venues/${venueId}/calibration`, a); setStatus("Calibration saved."); setCalibPts([]); await refreshAll(); }
    catch (e) { setStatus(`calibration failed: ${e.message}`); }
    finally { setBusy(false); }
  }

  // Errors go to the dialog. Without freshly built routes nothing is published:
  // the visitor apps would lose their directions.
  async function publish(confirm) {
    setBusy(true);
    try {
      const body = { confirm, amenityColors: Object.fromEntries(amenityColors) };
      const roads = await gatherRoadData();
      if (roads.roads.length) {
        const g = buildFrom(roads, bridgePxFromM(autoLinkM), manualLinks);
        setNavGraph(g);
        body.navGraph = navGraphDoc(g);
      }
      const res = await postJSON(`venues/${VENUE_SLUG}/publish`, body);
      setStatus(`Published ${res.zones} places${body.navGraph ? ` and ${body.navGraph.nodes.length} route points` : ""}. SAMS and the visitor apps now show this map.`);
      setConfirming(null);
    } finally { setBusy(false); }
  }

  const savePill = { idle: ["○", "text-neutral-500"], saving: ["⟳ Saving…", "text-amber-400"], saved: ["✓ All changes saved", "text-emerald-400"], error: ["⚠ Save failed", "text-red-400"] }[saveStatus];

  return (
    <div className="relative h-screen w-screen overflow-hidden bg-vbg dotgrid">
      {/* left: catalog — floating translucent card over the full-bleed map */}
      <aside className={`absolute top-2 left-2 bottom-2 w-72 z-20 rounded-2xl border border-vborder flex flex-col glass overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.5)] ${focus ? "hidden" : ""}`}>
        <div className="p-3 border-b border-vborder">
          <div className="mb-2"><VarleconLogo /></div>
          <h1 className="text-[11px] font-medium tracking-[0.18em] uppercase text-vsub mb-2">
            Saba Saba · Map Builder
          </h1>
          <div id="search-container">
            <div className="nebula"></div>
            <div className="starfield"></div>
            <div className="cosmic-dust"></div>
            <div className="cosmic-dust"></div>
            <div className="cosmic-dust"></div>
            <div className="stardust"></div>
            <div className="cosmic-ring"></div>
            <div id="main">
              <input className="input" type="text" placeholder="Search pavilions…"
                value={search} onChange={(e) => setSearch(e.target.value)} />
              <div id="input-mask"></div>
              <div id="cosmic-glow"></div>
              <div className="wormhole-border"></div>
              <div id="wormhole-icon">
                <svg strokeLinejoin="round" strokeLinecap="round" strokeWidth="2" stroke="#a9c7ff" fill="none" height="22" width="22" viewBox="0 0 24 24">
                  <circle r="10" cy="12" cx="12"></circle>
                  <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                  <path d="M2 12h20"></path>
                </svg>
              </div>
              <div id="search-icon">
                <svg strokeLinejoin="round" strokeLinecap="round" strokeWidth="2" stroke="url(#cosmic-search)" fill="none" height="22" width="22" viewBox="0 0 24 24">
                  <circle r="8" cy="11" cx="11"></circle>
                  <line y2="16.65" x2="16.65" y1="21" x1="21"></line>
                  <defs>
                    <linearGradient gradientTransform="rotate(45)" id="cosmic-search">
                      <stop stopColor="#a9c7ff" offset="0%"></stop>
                      <stop stopColor="#6e8cff" offset="100%"></stop>
                    </linearGradient>
                  </defs>
                </svg>
              </div>
            </div>
          </div>
          <p className="text-xs text-neutral-500 mt-2">{zones.length} zones · {pavilions.length} catalog · cal {cal ? "✓" : "✗"}</p>
        </div>
        <div className="flex-1 overflow-auto">
          {filtered.map((p) => (
            p.repeatable ? (
              <div key={`am-${p.code}`} className="flex items-center border-b border-vborder hover:bg-vsurf2">
                <button onClick={() => catalogClick(p)} className="flex-1 text-left px-3 py-2 text-sm">
                  <span className="font-mono text-xs mr-2" style={{ color: effColor(p) }}>{p.code}</span>
                  {p.name}
                  <span className="ml-2 text-[10px] text-neutral-500">×{zones.filter((z) => (z.name || "") === p.name).length}</span>
                </button>
                <input type="color" value={effColor(p)} onChange={(e) => setAmenityColor(p.name, e.target.value)}
                  title={`${p.name} colour`} className="w-6 h-6 mr-2 rounded cursor-pointer bg-transparent border border-neutral-700" />
              </div>
            ) : (
              <button key={`pv-${p.code}`} onClick={() => catalogClick(p)}
                className="w-full text-left px-3 py-2 text-sm border-b border-vborder hover:bg-vsurf2">
                <span className="font-mono text-xs text-emerald-400 mr-2">{p.code}</span>
                {p.name}
                {registeredMajors.has(majorFromGroup(p.group)) && <span className="ml-2 text-[10px] text-amber-400">●</span>}
              </button>
            )
          ))}
        </div>
      </aside>

      {/* map — fills the whole stage; the side cards float over it */}
      <main className="absolute inset-0 flex">
        {/* top-centre: focus toggle + save status (clear of the floating cards) */}
        <div className="absolute top-2 left-1/2 -translate-x-1/2 z-40 flex items-center gap-2">
          <button onClick={() => setFocus((v) => !v)} title={focus ? "Show panels (F)" : "Map only (F)"}
            className="w-8 h-8 rounded-lg glass border border-vborder text-vcyan flex items-center justify-center glow-hover">
            {focus
              ? <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M9 9H4V4M15 9h5V4M9 15H4v5M15 15h5v5" /></svg>
              : <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" /></svg>}
          </button>
          <div className="text-xs glass px-3 py-1.5 rounded-full border border-vborder">
            <span className={savePill[1]}>{savePill[0]}</span>
          </div>
          <button onClick={onFinish} disabled={busy || saveStatus === "saving"}
            className="text-xs font-semibold whitespace-nowrap rounded-full bg-amber-400 px-3 py-1.5 text-black disabled:opacity-50">Finish editing</button>
        </div>
        {/* floating glass tool dock */}
        {mode === "zones" && (
          <div className="absolute bottom-5 left-1/2 -translate-x-1/2 z-30 flex items-center gap-2.5 px-3 py-2 rounded-full glass border border-vborder shadow-[0_10px_30px_rgba(0,0,0,0.55)]">
            <DockBtn active={tool === "select"} onClick={() => setTool("select")} title="Select (V)">
              <svg viewBox="0 0 24 24" fill="currentColor" className="w-full h-full"><path d="M4 2l8.4 19.8 2.4-8 8-2.5z" /></svg>
            </DockBtn>
            <DockBtn active={tool === "pen"} onClick={() => setTool("pen")} title="Pen (P)">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="w-full h-full"><path d="M12 19l7-7 3 3-7 7-3-3z" /><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18z" /><path d="M2 2l7.6 7.6" /></svg>
            </DockBtn>
            <DockBtn active={tool === "road"} onClick={() => setTool("road")} title="Road (R)">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="w-full h-full"><path d="M7 21L9 3M17 21l-2-18M12 6v2M12 11v2M12 16v2" /></svg>
            </DockBtn>
            <DockBtn active={tool === "route"} onClick={() => setTool("route")} title="Route">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="w-full h-full"><circle cx="6" cy="19" r="2" /><circle cx="18" cy="5" r="2" /><path d="M8 18c8-1 0-13 8-13" /></svg>
            </DockBtn>
            <span className="w-px h-6 bg-vborder mx-0.5" />
            <DockBtn active={snap} onClick={() => setSnap((v) => !v)} title="Snap">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="w-full h-full"><path d="M6 3v7a6 6 0 0 0 12 0V3" /><path d="M6 7H3M21 7h-3" /></svg>
            </DockBtn>
            <DockBtn active={grid} onClick={() => setGrid((v) => !v)} title="Measurement grid (G)">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="w-full h-full"><rect x="3" y="3" width="18" height="18" rx="1" /><path d="M9 3v18M15 3v18M3 9h18M3 15h18" /></svg>
            </DockBtn>
            <DockBtn active={showDims} onClick={() => setShowDims((v) => !v)} title="Edge dimensions (M)">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="w-full h-full"><path d="M2 7h20M2 7v4M22 7v4M7 9V5M12 9V5M17 9V5" /></svg>
            </DockBtn>
            <DockBtn active={threeD} onClick={() => setThreeD((v) => !v)} title="3D buildings">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="w-full h-full"><path d="M12 2 3 7v10l9 5 9-5V7z" /><path d="M3 7l9 5 9-5M12 12v10" /></svg>
            </DockBtn>
            <DockBtn active={hideRoads} onClick={() => setHideRoads((v) => !v)} title={hideRoads ? "Show drawn roads" : "Hide drawn roads"}>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="w-full h-full"><path d="M4 20 9 4M20 20 15 4M12 8v2M12 13v2" /><path d="M3 3l18 18" /></svg>
            </DockBtn>
            <DockBtn disabled={!undoStack.length} onClick={undo} title="Undo">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="w-full h-full"><path d="M3 7v6h6" /><path d="M21 17a9 9 0 0 0-9-9 9 9 0 0 0-6 2.3L3 13" /></svg>
            </DockBtn>
            <DockBtn disabled={!redoStack.length} onClick={redo} title="Redo">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className="w-full h-full"><path d="M21 7v6h-6" /><path d="M3 17a9 9 0 0 1 9-9 9 9 0 0 1 6 2.3L21 13" /></svg>
            </DockBtn>
          </div>
        )}
        <div className="flex-1 overflow-hidden flex shadow-[inset_0_0_70px_rgba(0,198,222,0.05)]">
          <MapCanvas fill={true}
            dims={dims} roadsInner={roadsInner}
            zones={zones} selectedZoneId={selectedZone?.id} mode={mode} tool={tool} snap={snap}
            grid={grid} metresPerUnit={metresPerUnit} showDims={showDims} threeD={threeD} hideRoads={hideRoads} surfaceDefaults={surfaceDefaults}
            highlightIds={highlightIds} focusBox={focusBox} focusNonce={focusNonce} focusZoom={focusZoom} amenityColors={amenityColors}
            eyedrop={eyedrop} onEyedrop={applyEyedrop}
            beacons={mode === "beacons" ? beaconsPx : []} pendingBeacon={pendingBeacon} onBeaconClick={flyToBeacon}
            onBeaconDelete={(b) => removeBeacon(b.id)} onCancelPending={() => setPendingBeacon(null)}
            draft={mode === "zones" && (tool === "pen" || tool === "road" || tool === "route") ? draft : []} activeVertex={activeVertex}
            beaconVertexSet={taggedVertexSet} beaconVertexZoneId={selZone?.id}
            navGraph={navGraph} showNavGraph={showNavGraph} routePath={routePath}
            linkMode={linkMode} linkPick={linkPick} onNavNodeClick={onNavNodeClick}
            onSelectZone={selectZoneById} onPreview={preview} onCommit={commit} onActiveVertex={setActiveVertex} onDeleteVertex={deleteVertex} activeEdge={activeEdge}
            labelPositions={labelPositions} onLabelMove={onLabelMove} onLabelCommit={onLabelCommit}
            onDraftChange={setDraft} onDraftCommit={commitDraft}
            onMapClick={onMapClick} onZoneClick={(z) => selectZoneById(z.id)}
            onView={setView}
          />
        </div>
        {/* live zoom + grid readout — HTML chip, kept clear of the floating cards */}
        <div className={`absolute bottom-3 z-30 flex items-center gap-2 transition-all ${focus ? "left-3" : "left-[19rem]"}`}>
          <div className="text-xs glass px-2.5 py-1 rounded-lg border border-vborder text-vcyan font-mono">{view.zoom.toFixed(1)}×</div>
          {view.gridStep > 0 && (
            <div className="text-xs glass px-2.5 py-1 rounded-lg border border-vborder text-neutral-300">
              grid {view.gridStep}u{view.metresPerCell != null ? ` · ${view.metresPerCell} m/cell` : ""}
            </div>
          )}
        </div>
      </main>

      {/* right: contextual panel */}
      <aside className={`absolute top-2 right-2 bottom-2 w-80 z-20 rounded-2xl border border-vborder flex flex-col glass overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.5)] ${focus ? "hidden" : ""}`}>
        <div className="flex border-b border-vborder">
          {MODES.map((m) => (
            <button key={m} onClick={() => setMode(m)} className={`flex-1 py-2.5 text-xs capitalize transition-colors ${mode === m ? "text-vcyan border-b-2 border-vcyan bg-vsurf2/50" : "text-vsub hover:text-vtext"}`}>{m}</button>
          ))}
        </div>

        <div className="flex-1 overflow-auto p-3 flex flex-col gap-3">
          {/* multi-instance tour: jump to any one, or loop through them all */}
          {focusGroup && focusGroup.ids.length > 0 && (
            <div className="rounded-xl border border-vcyan/30 bg-vsurf2/40 p-2.5 flex flex-col gap-2">
              <div className="flex items-center justify-between">
                <div className="text-xs font-semibold text-vcyan">
                  {focusGroup.label}
                  <span className="ml-1.5 text-[10px] font-normal text-vsub">{focusGroup.ids.length} on map</span>
                </div>
                <button onClick={closeGroup} title="Close" className="text-neutral-500 hover:text-neutral-200 leading-none text-sm">✕</button>
              </div>
              <div className="flex items-center gap-1.5">
                <button onClick={() => stepInstance(-1)} title="Previous"
                  className="w-7 h-7 grid place-items-center rounded-lg bg-vsurf border border-vborder text-neutral-300 hover:text-vcyan hover:border-vcyan/40">‹</button>
                <button onClick={() => setLoopOn((v) => !v)} title="Loop through each one"
                  className={`flex-1 h-7 rounded-lg text-xs font-medium flex items-center justify-center gap-1.5 border transition-colors ${loopOn ? "v-active border-transparent" : "bg-vsurf border-vborder text-neutral-200 hover:border-vcyan/40"}`}>
                  {loopOn ? <><span className="text-[10px]">❚❚</span> Touring…</> : <><span className="text-[10px]">▶</span> Tour</>}
                </button>
                <button onClick={() => stepInstance(1)} title="Next"
                  className="w-7 h-7 grid place-items-center rounded-lg bg-vsurf border border-vborder text-neutral-300 hover:text-vcyan hover:border-vcyan/40">›</button>
                <button onClick={showAllInstances} title="Frame all"
                  className={`px-2 h-7 rounded-lg text-[11px] border transition-colors ${groupIdx < 0 ? "v-active border-transparent" : "bg-vsurf border-vborder text-neutral-300 hover:border-vcyan/40"}`}>All</button>
              </div>
              <div className="flex items-center gap-1">
                <span className="text-[10px] text-vsub mr-0.5 shrink-0">Speed</span>
                {[0.5, 1, 2, 3].map((s) => (
                  <button key={s} onClick={() => setTourSpeed(s)} title={`${s}× tour speed`}
                    className={`flex-1 h-6 rounded-md text-[11px] border transition-colors ${tourSpeed === s ? "v-active border-transparent" : "bg-vsurf border-vborder text-neutral-300 hover:border-vcyan/40"}`}>
                    {s}×
                  </button>
                ))}
              </div>
              <div className="flex flex-col gap-1 max-h-56 overflow-auto -mr-1 pr-1">
                {focusGroup.ids.map((id, i) => {
                  const z = zones.find((zz) => zz.id === id);
                  const active = i === groupIdx;
                  return (
                    <button key={id} onClick={() => gotoInstance(i)}
                      className={`flex items-center gap-2 text-left px-2 py-1.5 rounded-lg text-xs border transition-colors ${active ? "border-vcyan bg-vcyan/10 text-vcyan" : "border-vborder text-neutral-300 hover:bg-vsurf2"}`}>
                      <span className={`w-5 h-5 shrink-0 rounded-full grid place-items-center text-[10px] ${active ? "bg-vcyan text-vbg" : "bg-vsurf text-neutral-400"}`}>{i + 1}</span>
                      <span className="flex-1 truncate">{z?.name || "—"}</span>
                      <span className="text-[10px] text-neutral-500">maj {z?.major ?? "—"}</span>
                    </button>
                  );
                })}
              </div>
            </div>
          )}
          {mode === "zones" && (
            <>
              {tool === "route" ? (
                <>
                  <p className="text-xs text-vsub">Route mode 🅰️→🅱️</p>
                  <p className="text-xs text-neutral-500">Click the <span className="text-emerald-400">origin (A)</span>, points along the way, then double-click the <span className="text-red-400">destination (B)</span> · {draft.length} placed.</p>
                  <div className="flex gap-2">
                    <Button size="sm" variant="flat" onPress={() => setDraft((d) => d.slice(0, -1))} isDisabled={!draft.length}>Undo pt</Button>
                    <Button size="sm" variant="flat" onPress={() => setDraft([])} isDisabled={!draft.length}>Clear</Button>
                    <Button size="sm" color="primary" onPress={() => commitDraft(draft)} isDisabled={draft.length < 2 || busy}>Finish route</Button>
                  </div>
                  <p className="text-[11px] text-neutral-500">Renders a Google-style route with A/B pins and a moving dot. Click points along the roads to follow them.</p>
                </>
              ) : tool === "road" ? (
                <>
                  <p className="text-xs text-vsub">Road mode 🛣</p>
                  <p className="text-xs text-neutral-500">Click to drop points along the road · {draft.length} placed · double-click to finish (min 2).</p>
                  <div className="flex gap-2">
                    <Button size="sm" variant="flat" onPress={() => setDraft((d) => d.slice(0, -1))} isDisabled={!draft.length}>Undo pt</Button>
                    <Button size="sm" variant="flat" onPress={() => setDraft([])} isDisabled={!draft.length}>Clear</Button>
                    <Button size="sm" color="primary" onPress={() => commitDraft(draft)} isDisabled={draft.length < 2 || busy}>Finish road</Button>
                  </div>
                  <p className="text-[11px] text-neutral-500">Draws an open line (not a filled block). Saved like a zone; you can drag its handles afterward.</p>
                </>
              ) : tool === "pen" ? (
                <>
                  <Field label="New zone name" value={zoneName} onChange={setZoneName} placeholder="pick a pavilion…" />
                  <Field label="Major (zone id)" type="number" value={String(major)} onChange={setMajor} />
                  <p className="text-xs text-neutral-500">Click to drop points · {draft.length} placed · double-click to close.</p>
                  <div className="flex gap-2">
                    <Button size="sm" variant="flat" onPress={() => setDraft((d) => d.slice(0, -1))} isDisabled={!draft.length}>Undo pt</Button>
                    <Button size="sm" variant="flat" onPress={() => setDraft([])} isDisabled={!draft.length}>Clear</Button>
                    <Button size="sm" color="primary" onPress={() => commitDraft(draft)} isDisabled={draft.length < 3 || busy}>Close</Button>
                  </div>
                </>
              ) : selZone ? (
                <>
                  <Field label="Name" value={selZone.name} onChange={(v) => updateZoneMeta(selZone.id, { name: v })} />
                  <div className="grid grid-cols-2 gap-2 items-end">
                    <Field label="Major" type="number" value={String(selZone.major)} onChange={(v) => updateZoneMeta(selZone.id, { major: Number(v) || 0 })} />
                    <div className="text-xs text-neutral-500 pb-2">{selZone.polygon?.length ?? 0} pts</div>
                  </div>
                  <div className="flex items-center gap-2 flex-wrap">
                    <label className="text-xs text-vsub">Colour</label>
                    <input type="color"
                      value={colorOverrides[selZone.name] || amenityColors.get(((selZone.kind || selZone.name) || "").trim().toLowerCase()) || "#2ee06a"}
                      onChange={(e) => setAmenityColor(selZone.name, e.target.value)}
                      className="w-9 h-7 bg-transparent border border-neutral-700 rounded cursor-pointer" title="Zone colour" />
                    <button onClick={() => setEyedrop((v) => !v)} title="Copy colour from another zone — then click that zone"
                      className={`text-xs px-1.5 py-1 rounded ${eyedrop ? "v-active" : "bg-vsurf2 text-neutral-300"}`}>copy from zone</button>
                    {hasEyeDropper &&
                      <button onClick={pickScreenColor} title="Pick any colour on screen"
                        className="text-xs px-1.5 py-1 rounded bg-vsurf2 text-neutral-300">🔍 screen</button>}
                    {colorOverrides[selZone.name] &&
                      <button className="text-[11px] text-neutral-500 hover:text-neutral-300" onClick={() => clearColor(selZone.name)}>reset</button>}
                  </div>
                  {eyedrop && <p className="text-[11px] text-blue-300">Eyedropper on — click another zone to copy its colour.</p>}
                  <p className="text-[11px] text-amber-300/80">↳ Or click a pavilion on the left to assign its name. Major must be unique per zone (it’s the beacon group id).</p>
                  {/* amenity kind — drives colour/grouping independent of the (unique) name */}
                  <div className="flex items-center gap-2">
                    <label className="text-xs text-vsub shrink-0">Kind</label>
                    <select
                      value={selZone.kind || ""}
                      onChange={(e) => updateZoneMeta(selZone.id, { kind: e.target.value || null })}
                      className="flex-1 bg-vsurf2 border border-vborder rounded px-2 py-1 text-sm text-vtext focus:outline-none focus:border-vcyan/50">
                      <option value="">— none (pavilion / block) —</option>
                      {pavilions.filter((p) => p.repeatable).map((p) => (
                        <option key={p.code} value={p.name.trim().toLowerCase()}>{p.name}</option>
                      ))}
                    </select>
                  </div>
                  {/* surface material — flat ground textures vs extruded building */}
                  <div className="flex items-center gap-2">
                    <label className="text-xs text-vsub shrink-0">Surface</label>
                    <select
                      value={selZone.surface || ""}
                      onChange={(e) => updateZoneMeta(selZone.id, { surface: e.target.value || null })}
                      className="flex-1 bg-vsurf2 border border-vborder rounded px-2 py-1 text-sm text-vtext focus:outline-none focus:border-vcyan/50">
                      <option value="">Auto (by category)</option>
                      <option value="building">Building / Glass</option>
                      <option value="sand">Sand</option>
                      <option value="gravel">Gravel</option>
                      <option value="asphalt">Asphalt</option>
                      <option value="grass">Grass</option>
                    </select>
                  </div>
                  {/* tags — products/keywords used for search; comma-separated */}
                  <Field label="Tags" value={tagDraft ?? (selZone.tags ?? []).join(", ")} placeholder="sim cards, airtime"
                    onChange={(v) => { setTagDraft(v); updateZoneMeta(selZone.id, { tags: v.split(",").map((t) => t.trim()).filter(Boolean) }); }} />
                  {selZone.kind && (
                    <button onClick={() => applySurfaceToKind(selZone)}
                      className="text-[11px] text-vcyan hover:text-white text-left -mt-1">
                      ↳ Apply this surface to all “{selZone.kind}” zones
                    </button>
                  )}
                  {activeVertex && activeVertex.id === selZone.id && (
                    <Button size="sm" color="warning" variant="flat" onPress={() => deleteVertex(activeVertex.id, activeVertex.idx)} isDisabled={(selZone.polygon?.length || 0) <= 3}>
                      Delete selected point
                    </Button>
                  )}
                  {/* beacon anchor on a road/route vertex — node for the nav graph */}
                  {(() => {
                    const nm = (selZone.name || "").toLowerCase();
                    const isPath = nm.startsWith("road") || nm.startsWith("route");
                    if (!isPath || !activeVertex || activeVertex.id !== selZone.id) return null;
                    const existing = vertexBeacons[activeVertex.idx];
                    const vtx = selZone.polygon[activeVertex.idx];
                    return (
                      <div className="border-t border-vborder pt-2 mt-1 flex flex-col gap-2">
                        <p className="text-xs text-vsub">📍 Beacon anchor · point {activeVertex.idx + 1}</p>
                        {existing ? (
                          <div className="flex items-center justify-between text-xs">
                            <span className="text-pink-300">#{existing.minor}{existing.label ? ` · ${existing.label}` : ""}</span>
                            <button className="text-red-400 hover:text-red-300" onClick={() => removeBeacon(existing.id)}>Remove</button>
                          </div>
                        ) : (
                          <>
                            <div className="grid grid-cols-2 gap-2">
                              <Field label="Minor" type="number" value={vtxBeacon.minor} onChange={(v) => setVtxBeacon({ ...vtxBeacon, minor: v })} />
                              <Field label="Label" value={vtxBeacon.label} onChange={(v) => setVtxBeacon({ ...vtxBeacon, label: v })} />
                            </div>
                            <Button size="sm" color="primary" variant="flat" isDisabled={busy || vtxBeacon.minor === ""}
                              onPress={() => tagVertexBeacon(selZone, vtx, vtxBeacon.minor, vtxBeacon.label)}>
                              Set beacon here
                            </Button>
                            {!cal && <p className="text-[11px] text-amber-400">No calibration — stored in pixels.</p>}
                          </>
                        )}
                      </div>
                    );
                  })()}
                  {/* stacking order — persists + publishes (higher z = front) */}
                  <div className="flex gap-2">
                    <Button size="sm" variant="flat" className="flex-1" onPress={() => bringToFront(selZone)}>Bring to front</Button>
                    <Button size="sm" variant="flat" className="flex-1" onPress={() => sendToBack(selZone)}>Send to back</Button>
                  </div>
                  {/* twin pavilions — multiple labels on one shared outline */}
                  {(() => {
                    const twins = twinsOf(selZone);
                    return (
                      <div className="flex flex-col gap-1.5 border border-vborder rounded p-2">
                        <Button size="sm" variant="flat" color="primary" onPress={() => addTwin(selZone)} isDisabled={busy || (selZone.polygon?.length || 0) < 3}>
                          + Add twin label (same outline)
                        </Button>
                        {twins.length > 0 && (
                          <div className="flex flex-col gap-1.5">
                            <span className="text-[11px] text-neutral-500">Shares this outline ({twins.length + 1} pavilions) — click to edit:</span>
                            <div className="flex flex-wrap gap-1">
                              {twins.map((t) => (
                                <button key={t.id} onClick={() => { setSelectedZone(t); setActiveVertex(null); }}
                                  className="text-[11px] px-2 py-1 rounded bg-vsurf2 text-vcyan hover:bg-vcyan/20">
                                  {t.name || "(unnamed)"} · maj {t.major}
                                </button>
                              ))}
                            </div>
                            <Button size="sm" variant="flat" color="primary" onPress={() => bakeLabelFan([selZone, ...twins])}>
                              Pin labels to exact spots (so the app matches)
                            </Button>
                            <Button size="sm" variant="flat" color="warning" onPress={() => unlinkTwin(selZone)}>
                              Unlink “{selZone.name || "this"}” (make independent)
                            </Button>
                          </div>
                        )}
                      </div>
                    );
                  })()}
                  {labelPositions.has(selZone.id) && (
                    <Button size="sm" variant="flat" onPress={() => resetLabel(selZone.id)}>Reset label to auto position</Button>
                  )}
                  <Button size="sm" color="danger" variant="flat" onPress={() => setConfirming("delete")} isDisabled={busy}>Delete zone</Button>
                  <ul className="text-[11px] text-neutral-500 mt-1 space-y-0.5">
                    <li>• Drag a square handle to move a vertex</li>
                    <li>• Click a blue ⊕ to insert a vertex</li>
                    <li>• Click a vertex then Delete (or Alt-click it) to remove it</li>
                    <li>• Delete with no vertex picked removes the whole zone</li>
                    <li>• Drag a label to place it manually (reset above)</li>
                    <li>• Arrow keys nudge · ⌘/Ctrl-Z undo · saves automatically</li>
                  </ul>
                  {/* exact edge lengths — type a precise value (decimals) to resize an edge */}
                  {Array.isArray(selZone.polygon) && selZone.polygon.length >= 2 && (
                    <div className="border-t border-vborder pt-2 mt-1">
                      <p className="text-xs text-vsub mb-1.5">
                        Edge lengths {metresPerUnit ? "(metres)" : "(units — set a scale in Calibrate for metres)"}
                        {(() => {
                          const poly = selZone.polygon, n = poly.length;
                          const nm = (selZone.name || "").toLowerCase();
                          const open = nm.startsWith("road") || nm.startsWith("route");
                          const segs = open ? n - 1 : n;
                          let tot = 0;
                          for (let i = 0; i < segs; i++) { const a = poly[i], b = poly[(i + 1) % n]; tot += Math.hypot(b[0] - a[0], b[1] - a[1]); }
                          const t = metresPerUnit ? `${(tot * metresPerUnit).toFixed(1)} m` : `${Math.round(tot)} u`;
                          return <span className="text-vcyan font-semibold"> · {open ? "Total length" : "Perimeter"} {t}</span>;
                        })()}
                      </p>
                      <div className="flex flex-col gap-1.5 max-h-44 overflow-auto -mr-1 pr-1">
                        {(() => {
                          const poly = selZone.polygon;
                          const n = poly.length;
                          const nm = (selZone.name || "").toLowerCase();
                          const open = nm.startsWith("road") || nm.startsWith("route");
                          const segs = open ? n - 1 : n;
                          const rows = [];
                          for (let i = 0; i < segs; i++) {
                            const a = poly[i], b = poly[(i + 1) % n];
                            const lenU = Math.hypot(b[0] - a[0], b[1] - a[1]);
                            const val = metresPerUnit ? (lenU * metresPerUnit).toFixed(1) : String(Math.round(lenU));
                            const hot = activeEdge && activeEdge.id === selZone.id && activeEdge.idx === i;
                            rows.push(
                              <div key={`edge-${i}`}
                                onMouseEnter={() => setActiveEdge({ id: selZone.id, idx: i })}
                                onMouseLeave={() => setActiveEdge((e) => (e && e.idx === i ? null : e))}
                                className="flex items-center gap-2 text-xs rounded px-1 -mx-1 transition-colors"
                                style={hot ? { background: "rgba(34,211,238,0.12)" } : undefined}>
                                <span className={`w-5 h-5 shrink-0 grid place-items-center rounded-full text-[11px] font-semibold ${hot ? "bg-vcyan text-black" : "bg-vsurf2 text-neutral-400"}`}>{i + 1}</span>
                                <EdgeLengthInput
                                  value={val}
                                  onApply={(n) => setEdgeLength(selZone.id, i, n)}
                                  onFocusEdge={() => setActiveEdge({ id: selZone.id, idx: i })}
                                  onBlurEdge={() => setActiveEdge((s) => (s && s.idx === i ? null : s))}
                                />
                                <span className="text-neutral-500 shrink-0">{metresPerUnit ? "m" : "u"}</span>
                              </div>
                            );
                          }
                          return rows;
                        })()}
                      </div>
                    </div>
                  )}
                </>
              ) : (
                <>
                  <p className="text-xs text-vsub">Click a zone to select. Drag body to move, drag handles to reshape, ⊕ to add a point, Alt-click to delete.</p>
                  <p className="text-[11px] text-neutral-500">Tip: drawn a shape that says “Zone”? Select it, then click its pavilion on the left (or edit Name/Major here) to assign it.</p>
                </>
              )}
            </>
          )}

          {mode === "beacons" && (
            <>
              {/* All-beacons roster: every beacon across every zone, in one place */}
              <div className="rounded-lg border border-vborder bg-vsurf2/40 p-2.5 flex flex-col gap-2">
                <div className="flex items-center justify-between">
                  <p className="text-xs font-semibold text-vcyan">All beacons{allBeacons ? ` · ${allBeacons.length}` : ""}</p>
                  <Button size="sm" variant="flat" isDisabled={loadingAllBeacons || !zones.length} onPress={loadAllBeacons}>
                    {loadingAllBeacons ? "Loading…" : allBeacons ? "Refresh" : "Load all"}
                  </Button>
                </div>
                {allBeacons && (
                  <>
                    <input
                      className="w-full rounded-md bg-vsurf border border-vborder px-2 py-1 text-xs text-vtext"
                      placeholder="filter by minor / label / zone…"
                      value={allBeaconFilter}
                      onChange={(e) => setAllBeaconFilter(e.target.value)}
                    />
                    <div className="max-h-64 overflow-y-auto flex flex-col divide-y divide-vborder/40">
                      {(() => {
                        const q = allBeaconFilter.trim().toLowerCase();
                        const rows = q
                          ? allBeacons.filter((b) =>
                              String(b.minor).includes(q) ||
                              (b.label || "").toLowerCase().includes(q) ||
                              (b.zoneName || "").toLowerCase().includes(q))
                          : allBeacons;
                        if (!rows.length) return <p className="text-[11px] text-neutral-500 py-1">No matches.</p>;
                        return rows.map((b) => (
                          <div key={b.id} className="flex items-center justify-between gap-2 text-xs py-1">
                            <button className="flex-1 text-left hover:text-vcyan truncate" title={`Zoom to #${b.minor} in ${b.zoneName}`}
                              onClick={() => { selectZoneById(b.zoneId); flyToBeacon(b); }}>
                              <span className="text-vcyan tabular-nums">#{b.minor}</span>{" "}
                              <span className="text-vtext">{b.label || "(no label)"}</span>{" "}
                              <span className="text-neutral-500">· {b.zoneName}</span>{" "}
                              <span className="text-neutral-600">({b.x?.toFixed?.(1)}, {b.y?.toFixed?.(1)})</span>
                              {!b.is_calibrated && <span className="text-amber-400"> · uncal</span>}
                            </button>
                            <button className="text-red-400 shrink-0" title="Delete beacon" onClick={() => removeBeacon(b.id)}>✕</button>
                          </div>
                        ));
                      })()}
                    </div>
                    <p className="text-[10px] text-neutral-500">Click a row to zoom straight to that beacon (and select its zone). Lists every beacon in the venue, regardless of which zone owns it.</p>
                  </>
                )}
              </div>
              <p className="text-xs text-vsub">{selectedZone ? `Zone: ${selectedZone.name}` : "Click a zone to select it."}</p>
              <p className="text-[11px] text-neutral-500">On the map: click a beacon to zoom to it · Alt-click (or right-click) to delete · click the orange pin to cancel a placement.</p>
              {selectedZone && (
                <>
                  {(() => {
                    const nm = (selZone?.name || "").toLowerCase();
                    if (!nm.startsWith("road") && !nm.startsWith("route")) return null;
                    const n = autoLayPreview.length;
                    const m = measuredPreview.length;
                    return (
                      <>
                      <div className="rounded-lg border border-vcyan/30 bg-vsurf2/40 p-2.5 flex flex-col gap-2">
                        <p className="text-xs font-semibold text-vcyan">Auto-lay beacons (zigzag)</p>
                        <p className="text-[11px] text-neutral-500">
                          Drops calibrated beacons along this road, staggered side-to-side. Pre-calibrated (Tx@1m −62, major {BEACON_MAJOR}) — publish to push to the apps.
                        </p>
                        <div className="grid grid-cols-3 gap-2">
                          <Field label="Spacing m" type="number" value={autoLay.spacing} onChange={(v) => setAutoLay({ ...autoLay, spacing: Math.max(2, Number(v) || 15) })} />
                          <Field label="Stagger m" type="number" value={autoLay.stagger} onChange={(v) => setAutoLay({ ...autoLay, stagger: Math.max(0, Number(v) || 0) })} />
                          <Field label="Start #" type="number" value={autoLay.startMinor} onChange={(v) => setAutoLay({ ...autoLay, startMinor: Math.max(1, Number(v) || 100) })} />
                        </div>
                        <Button size="sm" color="primary" variant="flat" isDisabled={busy || !cal || n === 0}
                          onPress={() => autoLayBeacons(selZone)}>
                          {!cal ? "Calibrate first" : n === 0 ? "Road too short" : `Lay ${n} beacons · #${autoLay.startMinor}–${autoLay.startMinor + n - 1}`}
                        </Button>
                      </div>
                      <div className="rounded-lg border border-amber-500/30 bg-vsurf2/40 p-2.5 flex flex-col gap-2">
                        <p className="text-xs font-semibold text-amber-400">Measured spacing (tape)</p>
                        <p className="text-[11px] text-neutral-500">
                          Enter the gap in metres between each beacon and the next (comma/space separated).
                          {" "}{measuredGaps.length} gaps → <b>{measuredGaps.length + 1} beacons</b>. First sits at “Start offset” m from the road’s start; uses the Stagger + Start # above.
                        </p>
                        <textarea
                          className="w-full rounded-md bg-vsurf border border-vborder px-2 py-1.5 text-xs text-vtext font-mono"
                          rows={2} placeholder="e.g. 14, 16, 15, 13, 15"
                          value={autoLay.gaps}
                          onChange={(e) => setAutoLay({ ...autoLay, gaps: e.target.value })}
                        />
                        <div className="grid grid-cols-2 gap-2">
                          <Field label="Start offset m" type="number" value={autoLay.startOffset} onChange={(v) => setAutoLay({ ...autoLay, startOffset: Math.max(0, Number(v) || 0) })} />
                          <div className="flex items-end text-[11px] text-neutral-500">from the road’s start point</div>
                        </div>
                        <Button size="sm" color="warning" variant="flat" isDisabled={busy || !cal || m === 0}
                          onPress={() => measuredLayBeacons(selZone)}>
                          {!cal ? "Calibrate first" : m === 0 ? "Enter gaps above" : `Place ${m} beacons · #${autoLay.startMinor}–${autoLay.startMinor + m - 1}`}
                        </Button>
                      </div>
                      </>
                    );
                  })()}
                  <p className="text-xs text-neutral-500">Click the map to place a beacon{pendingBeacon ? " — set details:" : "."}</p>
                  <div className="grid grid-cols-2 gap-2">
                    <Field label="Minor" type="number" value={bForm.minor} onChange={(v) => setBForm({ ...bForm, minor: v })} />
                    <Field label="Tx@1m" type="number" value={bForm.mp} onChange={(v) => setBForm({ ...bForm, mp: v })} />
                  </div>
                  <div className="flex items-end gap-2">
                    <div className="flex-1 min-w-0">
                      <Field label="Label" value={bForm.label} onChange={(v) => setBForm({ ...bForm, label: v })} />
                    </div>
                    <Button size="sm" color="primary" variant={pendingBeacon ? "solid" : "bordered"} onPress={addBeacon} isDisabled={busy || !pendingBeacon} className="shrink-0 whitespace-nowrap">
                      {pendingBeacon ? "✓ Add beacon here" : "① Place on map"}
                    </Button>
                  </div>
                  {!pendingBeacon && <p className="text-[10px] text-neutral-500 -mt-1">Click the map first to drop the pin, then Add.</p>}
                  {!cal && <p className="text-[11px] text-amber-400">No calibration — beacons stored in pixels.</p>}
                  <div className="border-t border-vborder pt-2">
                    {beacons.map((b) => (
                      editingBeacon === b.id ? (
                        <div key={b.id} className="flex flex-col gap-2 py-2 border-b border-vborder/50">
                          <div className="grid grid-cols-2 gap-2">
                            <Field label="Minor" type="number" value={eForm.minor} onChange={(v) => setEForm({ ...eForm, minor: v })} />
                            <Field label="Tx@1m" type="number" value={eForm.mp} onChange={(v) => setEForm({ ...eForm, mp: v })} />
                          </div>
                          <Field label="Label" value={eForm.label} onChange={(v) => setEForm({ ...eForm, label: v })} />
                          <div className="flex gap-2">
                            <Button size="sm" color="primary" onPress={() => saveBeaconEdit(b)} isDisabled={busy}>Save</Button>
                            <Button size="sm" variant="flat" onPress={() => setEditingBeacon(null)} isDisabled={busy}>Cancel</Button>
                          </div>
                        </div>
                      ) : (
                        <div key={b.id} className="flex justify-between items-center text-xs py-1">
                          <span>#{b.minor} {b.label} ({b.x.toFixed?.(1)}, {b.y.toFixed?.(1)})</span>
                          <span className="flex gap-2">
                            <button className="text-vcyan hover:text-vcyan/80" onClick={() => startEditBeacon(b)}>Edit</button>
                            <button className="text-red-400" onClick={() => removeBeacon(b.id)}>✕</button>
                          </span>
                        </div>
                      )
                    ))}
                  </div>
                </>
              )}
            </>
          )}

          {mode === "edges" && (
            <>
              <p className="text-xs text-vsub">{selectedZone ? `From: ${selectedZone.name}` : "Click a zone to select it."}</p>
              {selectedZone && (
                <>
                  <select className="bg-vsurf2 text-sm rounded p-2" value={edgeTo} onChange={(e) => setEdgeTo(e.target.value)}>
                    <option value="">— link to zone —</option>
                    {zones.filter((z) => z.id !== selectedZone.id).map((z) => <option key={z.id} value={z.id}>{z.name}</option>)}
                  </select>
                  <Button size="sm" color="primary" onPress={addEdge} isDisabled={busy || !edgeTo}>Add edge {cal ? "(auto dist/heading)" : ""}</Button>
                  <div className="border-t border-vborder pt-2">
                    {edges.map((e) => (
                      <div key={e.id} className="flex justify-between text-xs py-1">
                        <span>→ {zones.find((z) => z.id === e.to_zone_id)?.name || e.to_zone_id}{e.distance_m != null && ` · ${e.distance_m}m ${e.heading_deg ?? ""}°`}</span>
                        <button className="text-red-400" onClick={() => removeEdge(e.id)}>✕</button>
                      </div>
                    ))}
                  </div>
                </>
              )}
            </>
          )}

          {mode === "calibrate" && (
            <>
              {/* quick scale — metres without GPS/UTM */}
              <div className="rounded-lg border border-vcyan/30 bg-vsurf2/40 p-2.5 flex flex-col gap-2">
                <p className="text-xs font-semibold text-vcyan">Quick scale (no GPS)</p>
                <p className="text-[11px] text-neutral-500">Turn on edge dimensions (M), read an edge’s “…u” value, and enter its real length. All labels then show metres.</p>
                <div className="flex items-center gap-2 text-sm">
                  <input type="number" inputMode="decimal" value={scaleU} onChange={(e) => setScaleU(e.target.value)} placeholder="584"
                    className="w-20 bg-vsurf2 border border-vborder rounded px-2 py-1.5 text-sm text-vtext focus:outline-none focus:border-vcyan/50" />
                  <span className="text-neutral-400 shrink-0">u =</span>
                  <input type="number" inputMode="decimal" value={scaleM} onChange={(e) => setScaleM(e.target.value)} placeholder="50"
                    className="w-20 bg-vsurf2 border border-vborder rounded px-2 py-1.5 text-sm text-vtext focus:outline-none focus:border-vcyan/50" />
                  <span className="text-neutral-400 shrink-0">m</span>
                </div>
                <div className="flex gap-3 items-center">
                  <button onClick={() => applyScale(scaleU, scaleM)} className="text-xs px-3 py-1.5 rounded-lg bg-vcyan text-vbg font-medium hover:brightness-110">Apply scale</button>
                  {manualMpu && <button className="text-[11px] text-neutral-500 hover:text-neutral-300" onClick={clearScale}>clear</button>}
                </div>
                {metresPerUnit
                  ? <p className="text-[11px] text-emerald-400">Scale: 1 u = {metresPerUnit.toFixed(3)} m{cal ? " (from UTM calibration)" : ""}.</p>
                  : <p className="text-[11px] text-amber-400">No scale yet — dimensions show raw units.</p>}
              </div>
              <p className="text-xs text-vsub mt-1">Or full GPS: click two points with known UTM (Arc 1960 / Zone 37S), then enter them.</p>
              {calibPts.map((p, i) => (
                <div key={i} className="border border-vborder rounded p-2">
                  <div className="text-xs text-cyan-400 mb-1">P{i + 1} · px [{p.px[0]}, {p.px[1]}]</div>
                  <div className="grid grid-cols-2 gap-2">
                    <Field label="Easting" value={p.e} onChange={(v) => setCalibField(i, "e", v)} />
                    <Field label="Northing" value={p.n} onChange={(v) => setCalibField(i, "n", v)} />
                  </div>
                </div>
              ))}
              <div className="flex gap-2">
                <Button size="sm" variant="flat" onPress={() => setCalibPts([])} isDisabled={!calibPts.length}>Reset</Button>
                <Button size="sm" color="primary" onPress={saveCalibration} isDisabled={busy || calibPts.length < 2}>Save calibration</Button>
              </div>
              {cal && <p className="text-[11px] text-emerald-400">Calibrated ✓</p>}

              {/* roads & routes — per-road length + venue total + beacon estimate */}
              <div className="border-t border-vborder pt-3 mt-2 flex flex-col gap-2">
                <p className="text-xs font-semibold text-vcyan">Roads &amp; routes ({roadStats.list.length})</p>
                {!metresPerUnit && <p className="text-[11px] text-amber-400">Set a scale above to see metres.</p>}
                <div className="flex flex-col gap-0.5 max-h-56 overflow-auto -mr-1 pr-1">
                  {roadStats.list.map((r) => (
                    <button key={r.id} onClick={() => { setMode("zones"); selectZoneById(r.id); const z = zones.find((x) => x.id === r.id); if (z) focusZones([z]); }}
                      className="flex items-center justify-between gap-2 text-xs px-2 py-1 rounded hover:bg-vsurf2 text-left">
                      <span className="truncate text-neutral-200">{r.name || "(unnamed)"}</span>
                      <span className="shrink-0 text-vsub tabular-nums">
                        {r.m != null ? `${r.m.toFixed(1)} m` : `${Math.round(r.units)} u`}
                        {r.m != null && <span className="text-neutral-500"> · {beaconsFor(r.m)}🔵</span>}
                      </span>
                    </button>
                  ))}
                  {!roadStats.list.length && <p className="text-[11px] text-neutral-500">No roads/routes drawn yet.</p>}
                </div>
                {roadStats.list.length > 0 && (
                  <>
                    <div className="flex items-center justify-between text-xs border-t border-vborder pt-2">
                      <span className="text-vsub">Total</span>
                      <span className="font-semibold text-vcyan tabular-nums">
                        {roadStats.totalM != null ? `${Math.round(roadStats.totalM)} m (${(roadStats.totalM / 1000).toFixed(2)} km)` : `${Math.round(roadStats.totalU)} u`}
                      </span>
                    </div>
                    {roadStats.totalM != null && (
                      <div className="flex items-center gap-2 text-xs">
                        <span className="text-vsub shrink-0">Beacon spacing</span>
                        <input type="number" min="5" step="1" value={beaconSpacing}
                          onChange={(e) => setBeaconSpacing(Math.max(5, Number(e.target.value) || 25))}
                          className="w-14 bg-vsurf2 border border-vborder rounded px-2 py-1 text-xs text-vtext focus:outline-none focus:border-vcyan/50" />
                        <span className="text-vsub">m →</span>
                        <span className="font-semibold text-vcyan tabular-nums">≈ {roadStats.list.reduce((s, r) => s + beaconsFor(r.m), 0)} beacons</span>
                      </div>
                    )}
                  </>
                )}
              </div>
            </>
          )}

          {mode === "settings" && (
            <>
              <p className="text-xs font-semibold text-vcyan">Display &amp; overlays</p>
              <div className="flex flex-col gap-1">
                {[
                  ["3D buildings", threeD, () => setThreeD((v) => !v)],
                  ["Edge dimensions", showDims, () => setShowDims((v) => !v)],
                  ["Measurement grid", grid, () => setGrid((v) => !v)],
                  ["Hide drawn roads", hideRoads, () => setHideRoads((v) => !v)],
                  ["Snap to grid", snap, () => setSnap((v) => !v)],
                  ["Zoom-focus whoosh", tourSound, () => setTourSound((v) => !v)],
                ].map(([label, on, toggle]) => (
                  <button key={label} onClick={toggle} className="flex items-center justify-between text-xs px-2 py-1.5 rounded hover:bg-vsurf2">
                    <span className="text-neutral-200">{label}</span>
                    <span className={`w-9 h-5 rounded-full relative transition-colors shrink-0 ${on ? "bg-vcyan" : "bg-vsurf2 border border-vborder"}`}>
                      <span className={`absolute top-0.5 w-4 h-4 rounded-full bg-white transition-all ${on ? "left-[18px]" : "left-0.5"}`} />
                    </span>
                  </button>
                ))}
              </div>

              <div className="border-t border-vborder pt-3 mt-1">
                <p className="text-xs font-semibold text-vcyan mb-1">Default surface by category</p>
                <p className="text-[11px] text-neutral-500 mb-2">Per-zone Surface still overrides. “Auto” = built-in default.</p>
                <div className="flex flex-col gap-1.5 max-h-64 overflow-auto -mr-1 pr-1">
                  {pavilions.filter((p) => p.repeatable).map((p) => {
                    const cat = p.name.trim().toLowerCase();
                    return (
                      <div key={p.code} className="flex items-center gap-2 text-xs">
                        <span className="flex-1 truncate text-neutral-300">{p.name}</span>
                        <select value={surfaceDefaults[cat] || ""} onChange={(e) => setSurfaceDefault(cat, e.target.value || null)}
                          className="w-24 bg-vsurf2 border border-vborder rounded px-1.5 py-1 text-xs text-vtext focus:outline-none focus:border-vcyan/50">
                          <option value="">Auto</option>
                          <option value="building">Building</option>
                          <option value="sand">Sand</option>
                          <option value="gravel">Gravel</option>
                          <option value="asphalt">Asphalt</option>
                          <option value="grass">Grass</option>
                        </select>
                      </div>
                    );
                  })}
                </div>
              </div>

              <div className="border-t border-vborder pt-3 mt-1 flex items-center gap-2 text-xs">
                <span className="text-vsub shrink-0">Beacon spacing</span>
                <input type="number" min="5" value={beaconSpacing}
                  onChange={(e) => setBeaconSpacing(Math.max(5, Number(e.target.value) || 25))}
                  className="w-16 bg-vsurf2 border border-vborder rounded px-2 py-1 text-xs text-vtext focus:outline-none focus:border-vcyan/50" />
                <span className="text-vsub">m</span>
              </div>

              <div className="border-t border-vborder pt-3 mt-1">
                <p className="text-xs font-semibold text-vcyan mb-1">Scale</p>
                <p className="text-[11px] text-neutral-400">
                  {metresPerUnit ? `1 unit = ${metresPerUnit.toFixed(3)} m${cal ? " (GPS calibrated)" : " (quick scale)"}` : "Not set — set it in the Calibrate tab."}
                </p>
              </div>

              <div className="border-t border-vborder pt-3 mt-1 flex flex-col gap-2">
                <p className="text-xs font-semibold text-vcyan">Navigation graph</p>
                <p className="text-[11px] text-neutral-500">
                  Connects all roads/routes into a walkable graph, welding them at junctions. Beacon-tagged vertices become entry/exit anchors.
                </p>
                <div className="flex items-center gap-2 text-xs">
                  <span className="text-vsub shrink-0">Auto-link gap</span>
                  <input type="number" min="0" step="1" value={autoLinkM}
                    onChange={(e) => setAutoLinkM(Math.max(0, Number(e.target.value) || 0))}
                    className="w-16 bg-vsurf2 border border-vborder rounded px-2 py-1 text-xs text-vtext focus:outline-none focus:border-vcyan/50" />
                  <span className="text-vsub">m</span>
                  <span className="text-[11px] text-neutral-500">bridge roads within this gap</span>
                </div>
                <div className="flex gap-2">
                  <Button size="sm" color="primary" variant="flat" className="flex-1" onPress={buildGraph} isDisabled={busy}>
                    Build &amp; preview
                  </Button>
                  <Button size="sm" variant="flat" className="flex-1" onPress={autoFitGraph} isDisabled={busy} title="Raise the gap until the whole network connects">
                    Auto-fit gap
                  </Button>
                </div>
                {navGraph && (
                  <>
                    {/* hand-link: connect two nodes the auto-bridge missed */}
                    <div className="flex flex-col gap-1.5 rounded-lg border border-vborder bg-vsurf2/40 p-2">
                      <button onClick={() => { setLinkMode((v) => !v); setLinkPick(null); if (!showNavGraph) setShowNavGraph(true); }}
                        className="flex items-center justify-between text-xs">
                        <span className="text-neutral-200">Link roads by hand</span>
                        <span className={`w-9 h-5 rounded-full relative transition-colors shrink-0 ${linkMode ? "bg-vcyan" : "bg-vsurf2 border border-vborder"}`}>
                          <span className={`absolute top-0.5 w-4 h-4 rounded-full bg-white transition-all ${linkMode ? "left-[18px]" : "left-0.5"}`} />
                        </span>
                      </button>
                      {linkMode && <p className="text-[11px] text-vcyan">{linkPick ? "Click a second node to connect." : "Click a node on the map to start a link."}</p>}
                      {manualLinks.length > 0 && (
                        <div className="flex flex-col gap-1">
                          {manualLinks.map((_, i) => (
                            <div key={i} className="flex items-center justify-between text-[11px] text-neutral-300">
                              <span>Hand link {i + 1}</span>
                              <button className="text-red-400 hover:text-red-300" onClick={() => removeManualLink(i)}>Remove</button>
                            </div>
                          ))}
                        </div>
                      )}
                    </div>
                    <button onClick={() => setShowNavGraph((v) => !v)} className="flex items-center justify-between text-xs px-2 py-1.5 rounded hover:bg-vsurf2">
                      <span className="text-neutral-200">Show graph overlay</span>
                      <span className={`w-9 h-5 rounded-full relative transition-colors shrink-0 ${showNavGraph ? "bg-vcyan" : "bg-vsurf2 border border-vborder"}`}>
                        <span className={`absolute top-0.5 w-4 h-4 rounded-full bg-white transition-all ${showNavGraph ? "left-[18px]" : "left-0.5"}`} />
                      </span>
                    </button>
                    <p className="text-[11px] text-neutral-400">
                      {navGraph.nodes.length} nodes · {navGraph.edges.length} edges ·{" "}
                      {navGraph.nodes.filter((n) => n.degree >= 3).length} junctions ·{" "}
                      <span className="text-pink-300">{navGraph.nodes.filter((n) => n.beacon).length} beacons</span>
                    </p>
                    <Button size="sm" variant="flat" onPress={exportNavGraph} isDisabled={busy}>
                      Download nav-graph JSON
                    </Button>
                    {/* route preview: any origin beacon → any destination (beacon or zone) */}
                    <div className="border-t border-vborder pt-2 mt-1 flex flex-col gap-1.5">
                      <p className="text-[11px] text-vsub">Preview route (detected beacon → destination)</p>
                      {(() => {
                        const beaconNodes = navGraph.nodes.filter((n) => n.beacon);
                        const bopt = (n) => <option key={`b${n.id}`} value={n.id}>{n.beacon.label || `#${n.beacon.minor}`}</option>;
                        const sel = "bg-vsurf2 border border-vborder rounded px-2 py-1 text-xs text-vtext focus:outline-none focus:border-vcyan/50";
                        if (beaconNodes.length < 1) return <p className="text-[11px] text-amber-400">Tag at least one beacon to route from.</p>;
                        const destZones = zones.filter((z) => {
                          const nm = (z.name || "").toLowerCase();
                          return Array.isArray(z.polygon) && z.polygon.length >= 3 && nm && !nm.startsWith("road") && !nm.startsWith("route");
                        }).slice().sort((a, b) => (a.name || "").localeCompare(b.name || ""));
                        const destVal = routeToZone !== "" ? `z:${routeToZone}` : (routeTo !== "" ? `b:${routeTo}` : "");
                        const onDest = (v) => {
                          if (v.startsWith("z:")) { setRouteToZone(v.slice(2)); setRouteTo(""); }
                          else if (v.startsWith("b:")) { setRouteTo(v.slice(2)); setRouteToZone(""); }
                          else { setRouteTo(""); setRouteToZone(""); }
                        };
                        return (
                          <>
                            <div className="flex items-center gap-1.5">
                              <select className={`${sel} flex-1`} value={routeFrom} onChange={(e) => setRouteFrom(e.target.value)}>
                                <option value="">From beacon…</option>{beaconNodes.map(bopt)}
                              </select>
                              <span className="text-vsub">→</span>
                              <select className={`${sel} flex-1`} value={destVal} onChange={(e) => onDest(e.target.value)}>
                                <option value="">To…</option>
                                <optgroup label="Beacons">{beaconNodes.map((n) => <option key={`db${n.id}`} value={`b:${n.id}`}>{n.beacon.label || `#${n.beacon.minor}`}</option>)}</optgroup>
                                <optgroup label="Zones">{destZones.map((z) => <option key={`dz${z.id}`} value={`z:${z.id}`}>{z.name}</option>)}</optgroup>
                              </select>
                            </div>
                            <div className="flex gap-2">
                              <Button size="sm" color="primary" variant="flat" className="flex-1" isDisabled={routeFrom === "" || (routeTo === "" && routeToZone === "")}
                                onPress={runRoutePreview}>Preview route</Button>
                              {routePath && <Button size="sm" variant="flat" onPress={() => setRoutePath(null)}>Clear</Button>}
                            </div>
                          </>
                        );
                      })()}
                    </div>
                  </>
                )}
              </div>
            </>
          )}
        </div>

        <div className="border-t border-vborder p-3">
          <button onClick={() => setConfirming("publish")} disabled={busy || saveStatus === "saving"} className="vbtn-primary w-full py-2.5 text-sm">Publish to visitors</button>
          {status && <div className="text-xs text-neutral-300 bg-vsurf rounded p-2 mt-2 break-words">{status}</div>}
        </div>
      </aside>

      {confirming === "publish" && (
        <ConfirmTyping title="Publish the map?" phrase={data.publish_phrase} action="Publish"
          onConfirm={publish} onClose={() => setConfirming(null)}>
          <p>Everything changed on the map so far, by anyone, goes live in SAMS and on visitors’ phones.</p>
        </ConfirmTyping>
      )}
      {confirming === "delete" && selZone && (
        <ConfirmTyping danger title={`Delete “${selZone.name || "unnamed place"}”?`} phrase={(selZone.name || "").replace(/[—–]/g, "-").replace(/\s+/g, " ").trim() || "delete"} /* the long dash is not on a keyboard */ action="Delete"
          onConfirm={async () => { await deleteZone(); setConfirming(null); }} onClose={() => setConfirming(null)}>
          <p>Its shape and beacons are deleted from the wayfinder’s data. This cannot be undone.</p>
        </ConfirmTyping>
      )}
    </div>
  );
}
