"use client";

import { useEffect, useMemo, useRef, useState } from "react";
import { snapOutOfPolys, pointInPoly } from "../lib/geo";

// The drawable/pannable world extends beyond the roads SVG (same aspect ratio),
// so the grounds can be mapped past the road network's bounds. The roads keep
// their native 0..dims coordinates; this just enlarges where you can pan/draw.
const WORLD_PAD = 0.6; // 60% margin on each side
function worldBounds(dims) {
  return {
    x0: -dims.w * WORLD_PAD, y0: -dims.h * WORLD_PAD,
    w: dims.w * (1 + 2 * WORLD_PAD), h: dims.h * (1 + 2 * WORLD_PAD),
  };
}

// pick a "nice" grid spacing (…, 1, 2, 5, 10, 20, 50, …) ≥ a target size
function niceStep(target) {
  if (!(target > 0)) return 1;
  const pow = Math.pow(10, Math.floor(Math.log10(target)));
  for (const m of [1, 2, 5, 10]) if (pow * m >= target) return pow * m;
  return pow * 10;
}

// rotate a point around a centre by `ang` radians. Keep fractional precision —
// rounding to whole units distorts short edges (rotation must preserve lengths).
function rotatePt(p, c, ang) {
  const s = Math.sin(ang), co = Math.cos(ang);
  const dx = p[0] - c[0], dy = p[1] - c[1];
  const f = (x) => Math.round(x * 1000) / 1000;
  return [f(c[0] + dx * co - dy * s), f(c[1] + dx * s + dy * co)];
}

// shade a hex colour: f<1 darkens, f>1 lightens (toward white). Used to derive
// gem-like wall/roof tones from a building's own colour for the 3D view.
function hexToRgb(c) {
  let s = String(c || "").trim().replace("#", "");
  if (s.length === 3) s = s.split("").map((x) => x + x).join("");
  if (s.length < 6) return { r: 46, g: 224, b: 106 };
  const n = parseInt(s.slice(0, 6), 16);
  return { r: (n >> 16) & 255, g: (n >> 8) & 255, b: n & 255 };
}
function shade(c, f) {
  const { r, g, b } = hexToRgb(c);
  const ch = (v) => {
    const x = f <= 1 ? v * f : v + (255 - v) * (f - 1);
    return Math.max(0, Math.min(255, Math.round(x))).toString(16).padStart(2, "0");
  };
  return `#${ch(r)}${ch(g)}${ch(b)}`;
}

// Ground surfaces (flat, textured) vs "building" (extruded). Add a key here and
// a matching <pattern id="surf-KEY"> in the SVG to extend the library.
const GROUND_SURFACES = new Set(["sand", "gravel", "asphalt", "grass"]);
const ALL_SURFACES = ["building", ...GROUND_SURFACES];
// default surface per category (overridable per zone). Keyword match on kind/name.
function categorySurface(z) {
  const k = ((z.kind || z.name) || "").toLowerCase();
  if (k.startsWith("open space")) return "sand";
  if (k.startsWith("open area")) return "grass";
  if (k.includes("parking")) return "asphalt";
  return "building";
}
// effective surface: explicit per-zone override → configured category default →
// built-in category fallback.
function effectiveSurface(z, defaults) {
  const s = (z.surface || "").toLowerCase();
  if (s && (s === "building" || GROUND_SURFACES.has(s))) return s;
  const cat = ((z.kind || z.name) || "").trim().toLowerCase();
  const d = defaults && defaults[cat];
  if (d && (d === "building" || GROUND_SURFACES.has(d))) return d;
  return categorySurface(z);
}

const DEFAULT_ZOOM = 2.7; // initial admin zoom
function defaultVb(dims) {
  const A = dims.w / dims.h;
  const w = dims.w / DEFAULT_ZOOM;
  const h = w / A;
  return { x: (dims.w - w) / 2, y: (dims.h - h) / 2, w, h };
}

// Vector polygon editor over the true-vector roads base.
// Tools:
//   select — click a zone to select; drag its body to move; drag square vertex
//            handles to reshape; click round "+" edge-midpoint handles to insert
//            a vertex; Alt-click a vertex to delete it. Live preview + autosave.
//   pen    — click to drop points for a new polygon; double-click (or click the
//            first point) to close it.
// Always: scroll to zoom, drag empty space to pan. Snapping to other vertices /
// grid when enabled. Handles keep constant on-screen size at any zoom.
export default function MapCanvas({
  dims,
  zones, selectedZoneId, mode, tool, snap, amenityColors = new Map(),
  highlightIds = null, focusBox = null, focusNonce = 0, focusZoom = null,
  grid = false, metresPerUnit = null, showDims = false,
  eyedrop = false, onEyedrop, fill = false,
  beacons = [], pendingBeacon = null,
  draft = [], activeVertex = null, activeEdge = null,
  beaconVertexSet = null, beaconVertexZoneId = null, navGraph = null, showNavGraph = false, routePath = null,
  linkMode = false, linkPick = null, onNavNodeClick,
  labelPositions = null, onLabelMove, onLabelCommit, threeD = false, hideRoads = false, surfaceDefaults = null,
  roadsInner = "", inset = null, zoomBy = null,
  pins = [], activePin = null, crosshair = false, onPinMove, onPinClick, // view mode: pins on the map
  onSelectZone, onPreview, onCommit, onActiveVertex,
  onDraftChange, onDraftCommit,
  onMapClick, onZoneClick, onView, onDeleteVertex, onBeaconClick, onBeaconDelete, onCancelPending,
}) {
  const svgRef = useRef(null);
  const drag = useRef(null);     // active drag descriptor
  const pan = useRef(null);
  const moved = useRef(false);
  const [pinAt, setPinAt] = useState(null); // the pin being dragged: { id, x, y }
  const tapped = useRef(null);   // view mode: the zone under the finger, opened on tap (not on drag)
  const touches = useRef(new Map()); // active pointers, for two-finger zoom
  const pinch = useRef(null);
  const suppress = useRef(false); // skip the trailing svg click after a handle/body press
  const [vb, setVb] = useState(() => (mode === "view" ? { x: 0, y: 0, w: dims.w, h: dims.h } : defaultVb(dims)));
  const [cursor, setCursor] = useState(null); // for pen rubber-band
  const [overBuild, setOverBuild] = useState(false); // raw cursor sits on a building (path snapped)
  const [rotDeg, setRotDeg] = useState(null); // live angle badge while rotating
  // suppress the heavy animated glow filter while actively zooming/panning
  const [interacting, setInteracting] = useState(false);
  const interactTimer = useRef(0);
  const markInteracting = () => {
    setInteracting((v) => v || true);          // flips once; no re-render while already true
    clearTimeout(interactTimer.current);
    interactTimer.current = setTimeout(() => setInteracting(false), 200);
  };
  const [screenW, setScreenW] = useState(0);  // rendered px width of the svg
  const [screenH, setScreenH] = useState(0);  // rendered px height of the svg

  // start at 2.7× (centred on the map) whenever the basemap size resolves
  useEffect(() => { if (mode !== "view") setVb(defaultVb(dims)); }, [dims.w, dims.h]); // eslint-disable-line react-hooks/exhaustive-deps

  // once the zones arrive, re-centre that 2.7× view on them (first load only)
  const framedRef = useRef(false);
  useEffect(() => {
    if (mode === "view" || framedRef.current || !zones || zones.length === 0) return;
    let a = Infinity, b = Infinity, c = -Infinity, d = -Infinity;
    for (const z of zones) for (const p of (z.polygon || [])) {
      a = Math.min(a, p[0]); b = Math.min(b, p[1]); c = Math.max(c, p[0]); d = Math.max(d, p[1]);
    }
    if (!Number.isFinite(a)) return;
    framedRef.current = true;
    const A = dims.w / dims.h;
    const W = worldBounds(dims);
    const w = dims.w / DEFAULT_ZOOM;        // hold the 2.7× zoom level
    const h = w / A;
    const x = Math.max(W.x0, Math.min(W.x0 + W.w - w, (a + c) / 2 - w / 2));
    const y = Math.max(W.y0, Math.min(W.y0 + W.h - h, (b + d) / 2 - h / 2));
    setVb({ x, y, w, h });
  }, [zones, dims.w, dims.h]);

  const vbRef = useRef(vb);
  useEffect(() => { vbRef.current = vb; }, [vb]);

  // smooth fly-to: animate the viewBox toward a target over ~550ms
  const animRef = useRef(0);
  function animateViewBox(target) {
    cancelAnimationFrame(animRef.current);
    const start = { ...vbRef.current };
    let t0 = null;
    const dur = 550;
    const step = (now) => {
      if (t0 == null) t0 = now;
      markInteracting();           // suppress the heavy glow during the fly
      const t = Math.min(1, (now - t0) / dur);
      const e = t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2; // easeInOut
      setVb({
        x: start.x + (target.x - start.x) * e,
        y: start.y + (target.y - start.y) * e,
        w: start.w + (target.w - start.w) * e,
        h: start.h + (target.h - start.h) * e,
      });
      if (t < 1) animRef.current = requestAnimationFrame(step);
    };
    animRef.current = requestAnimationFrame(step);
  }

  // fly to fit a [minX,minY,maxX,maxY] box when a focus is requested
  useEffect(() => {
    if (!focusBox) return;
    const [minX, minY, maxX, maxY] = focusBox;
    const A = dims.w / dims.h;
    // Viewer: fit the box in the part of the screen the panels leave free.
    if (inset) {
      const { width: sw, height: sh } = svgRef.current.getBoundingClientRect();
      const freeW = Math.max(80, sw - inset.left), freeH = Math.max(80, sh - inset.bottom);
      const maxScale = Math.max(sw, sh * A) / (dims.w / 6); // don't dive so deep that the surroundings vanish
      const s = Math.min(maxScale, freeW / (Math.max(1, maxX - minX) * 1.12), freeH / (Math.max(1, maxY - minY) * 1.12));
      const w = Math.max(sw, sh * A) / s, h = w / A;
      const cx = (minX + maxX) / 2 - inset.left / 2 / s, cy = (minY + maxY) / 2 + inset.bottom / 2 / s;
      const target = { x: cx - w / 2, y: cy - h / 2, w, h };
      if (focusNonce <= 1) setVb(target); else animateViewBox(target); // no flight on opening
      return;
    }
    const bw = Math.max(1, maxX - minX), bh = Math.max(1, maxY - minY);
    const cx = (minX + maxX) / 2, cy = (minY + maxY) / 2;
    const W = worldBounds(dims);
    // focusZoom set → hold an exact zoom (e.g. 2.7× overview) centred on the box;
    // otherwise fit the box snugly with padding.
    let w = focusZoom
      ? Math.min(W.w, Math.max(dims.w / 60, dims.w / focusZoom))
      : Math.min(W.w, Math.max(dims.w / 40, Math.max(bw, bh * A) * 1.8));
    const h = w / A;
    const x = Math.max(W.x0, Math.min(W.x0 + W.w - w, cx - w / 2));
    const y = Math.max(W.y0, Math.min(W.y0 + W.h - h, cy - h / 2));
    animateViewBox({ x, y, w, h });
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [focusNonce]);

  // zoom buttons: { n, factor }, a new n each press
  useEffect(() => {
    if (!zoomBy) return;
    const v = vbRef.current, W = worldBounds(dims);
    const w = Math.min(W.w, Math.max(dims.w / 60, v.w / zoomBy.factor)), h = w * (dims.h / dims.w);
    animateViewBox({ x: v.x + (v.w - w) / 2, y: v.y + (v.h - h) / 2, w, h });
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [zoomBy]);

  // track the svg's on-screen width so handles/strokes can be sized in TRUE
  // screen pixels (the map renders far smaller than its 4902-unit viewBox).
  useEffect(() => {
    const svg = svgRef.current;
    if (!svg || typeof ResizeObserver === "undefined") return;
    const ro = new ResizeObserver((es) => { setScreenW(es[0].contentRect.width); setScreenH(es[0].contentRect.height); });
    ro.observe(svg);
    const rect = svg.getBoundingClientRect();
    setScreenW(rect.width); setScreenH(rect.height);
    return () => ro.disconnect();
  }, []);

  // uniform viewBox→screen scale. In fill/slice mode the viewBox is scaled to
  // COVER the box (edges cropped), so HUD pinned to the raw viewBox corner ends
  // up off-screen — anchor it to the VISIBLE sub-rectangle instead.
  const scale = screenW && screenH
    ? (fill ? Math.max(screenW / vb.w, screenH / vb.h) : Math.min(screenW / vb.w, screenH / vb.h))
    : 0;
  const unitPerPx = scale ? 1 / scale : (screenW ? vb.w / screenW : vb.w / dims.w);
  const r = (px) => px * unitPerPx;

  // Building blocks a drawn path must not sit on top of. Roads/routes are
  // polylines, not obstacles — a path is allowed to run along them.
  const buildingObstacles = useMemo(
    () => zones.filter((z) => {
      const nm = (z.name || "").toLowerCase();
      return Array.isArray(z.polygon) && z.polygon.length >= 3
        && !nm.startsWith("road") && !nm.startsWith("route");
    }).map((z) => z.polygon),
    [zones]
  );
  // Push a path point just outside any building it lands on (8px clearance).
  const avoidBuildings = (c) => (c ? snapOutOfPolys(c, buildingObstacles, r(8)).point : c);
  // True while the raw cursor is over a building (drives the red feedback dot).
  const overBuilding = (c) => !!c && buildingObstacles.some((poly) => pointInPoly(c, poly));

  // adjacency for the nav graph — lets a connector ease into each road's direction
  const navAdj = useMemo(() => {
    if (!navGraph) return null;
    const adj = navGraph.nodes.map(() => []);
    navGraph.edges.forEach((e) => { adj[e.a]?.push(e.b); adj[e.b]?.push(e.a); });
    return adj;
  }, [navGraph]);
  // smooth cubic path A→B that leaves each node tangent to its road (like a real merge)
  const connectorPath = (A, B) => {
    const len = Math.hypot(B.x - A.x, B.y - A.y) || 1;
    const tangent = (node, otherId) => {
      for (const to of (navAdj?.[node.id] || [])) {
        if (to === otherId) continue;
        const o = navGraph.nodes[to];
        const dx = node.x - o.x, dy = node.y - o.y, d = Math.hypot(dx, dy) || 1;
        return [dx / d, dy / d]; // points out of the node, continuing its road
      }
      const dx = B.x - A.x, dy = B.y - A.y, d = Math.hypot(dx, dy) || 1; // fallback: straight
      return node.id === A.id ? [dx / d, dy / d] : [-dx / d, -dy / d];
    };
    const ta = tangent(A, B.id), tb = tangent(B, A.id);
    const k = Math.min(len * 0.4, r(70));
    return `M ${A.x} ${A.y} C ${A.x + ta[0] * k} ${A.y + ta[1] * k} ${B.x + tb[0] * k} ${B.y + tb[1] * k} ${B.x} ${B.y}`;
  };

  // label size scales with the shape's on-screen size (so a zoomed-in/large
  // block gets a readable label), clamped to ~12–44px screen.
  const labelFont = (poly) => {
    let aX = Infinity, bX = -Infinity, aY = Infinity, bY = -Infinity;
    for (const p of poly) { if (p[0] < aX) aX = p[0]; if (p[0] > bX) bX = p[0]; if (p[1] < aY) aY = p[1]; if (p[1] > bY) bY = p[1]; }
    const sizePx = Math.min(bX - aX, bY - aY) / unitPerPx;   // shape's smaller dim, in screen px
    return r(Math.max(12, Math.min(sizePx * 0.16, 44)));     // 12–44px, ~16% of the shape
  };
  const visW = scale && fill ? screenW / scale : vb.w;
  const visH = scale && fill ? screenH / scale : vb.h;
  const visX = vb.x + (vb.w - visW) / 2;
  const visY = vb.y + (vb.h - visH) / 2;

  function toCoords(clientX, clientY) {
    const svg = svgRef.current;
    const pt = svg.createSVGPoint();
    pt.x = clientX; pt.y = clientY;
    const ctm = svg.getScreenCTM();
    if (!ctm) return null;
    const loc = pt.matrixTransform(ctm.inverse());
    return [Math.round(loc.x), Math.round(loc.y)];
  }

  // snap a candidate point ONLY when it's genuinely near a target — otherwise
  // return it untouched so dragging stays free and precise (no grid quantising).
  function snapPoint(p, excludeId) {
    if (!snap) return p;
    const thresh = r(10);                     // ~10 screen px, zoom-aware
    // 1) snap to a nearby vertex of another zone (helps align adjacent blocks)
    let best = null, bd = thresh;
    for (const z of zones) {
      if (z.id === excludeId || !Array.isArray(z.polygon)) continue;
      for (const v of z.polygon) {
        const d = Math.hypot(v[0] - p[0], v[1] - p[1]);
        if (d < bd) { bd = d; best = v; }
      }
    }
    if (best) return [best[0], best[1]];
    // 2) gentle grid: only pull an axis when within a few px of a grid line
    const g = 25, pull = r(4);
    const gx = Math.round(p[0] / g) * g, gy = Math.round(p[1] / g) * g;
    return [Math.abs(gx - p[0]) < pull ? gx : p[0], Math.abs(gy - p[1]) < pull ? gy : p[1]];
  }

  // ---------- zoom (native NON-passive wheel listener) ----------
  // React's onWheel is passive, so preventDefault() is ignored and trackpad
  // pinch zooms the whole page. Attach natively with { passive:false } on the
  // svg so zoom stays confined to the working area and never zooms the browser.
  useEffect(() => {
    const svg = svgRef.current;
    if (!svg) return;
    // Coalesce wheel events to one state update per animation frame. A trackpad
    // pinch fires many events per frame; without this each one forces a full
    // re-render — painfully sluggish in 3D where every block is an extruded path.
    let raf = 0, pending = null;
    const flush = () => { raf = 0; if (pending) { setVb(pending); pending = null; } };
    function onWheel(e) {
      e.preventDefault();
      markInteracting();
      // accumulate against the latest pending target so events within one frame
      // compound (zoom factor and re-centre stay correct) instead of overwriting.
      const cur = pending || vbRef.current;
      const rect = svg.getBoundingClientRect();
      const cx = cur.x + ((e.clientX - rect.left) / rect.width) * cur.w;
      const cy = cur.y + ((e.clientY - rect.top) / rect.height) * cur.h;
      // gentle, proportional zoom; clamped so a page-mode delta can't jump wildly
      const f = Math.min(1.5, Math.max(0.6667, Math.exp(e.deltaY * 0.0012)));
      const W = worldBounds(dims);
      const w = Math.min(W.w, Math.max(dims.w / 60, cur.w * f));
      const h = w * (dims.h / dims.w);
      const x = Math.max(W.x0, Math.min(W.x0 + W.w - w, cx - (cx - cur.x) * (w / cur.w)));
      const y = Math.max(W.y0, Math.min(W.y0 + W.h - h, cy - (cy - cur.y) * (h / cur.h)));
      pending = { x, y, w, h };
      if (!raf) raf = requestAnimationFrame(flush);
    }
    svg.addEventListener("wheel", onWheel, { passive: false });
    return () => { svg.removeEventListener("wheel", onWheel); if (raf) cancelAnimationFrame(raf); };
  }, [dims.w, dims.h]);

  // ---------- pointer ----------
  function bgPointerDown(e) {
    if (e.pointerType === "touch") {
      touches.current.set(e.pointerId, [e.clientX, e.clientY]);
      if (touches.current.size === 2) {
        const [a, b] = [...touches.current.values()];
        pinch.current = { dist: Math.hypot(a[0] - b[0], a[1] - b[1]) || 1, w: vb.w, mid: toCoords((a[0] + b[0]) / 2, (a[1] + b[1]) / 2) };
        pan.current = null; moved.current = true;
        return;
      }
    }
    if (mode === "view") suppress.current = false; // a pin released outside the map left it set
    // empty-space press: start panning (or a pen/select click on up)
    if (drag.current) return;
    pan.current = { sx: e.clientX, sy: e.clientY, vb: { ...vb } };
    moved.current = false;
  }

  function pinDown(e, p) {
    if (!onPinMove) return;
    e.stopPropagation();
    suppress.current = true;
    const c = toCoords(e.clientX, e.clientY);
    if (c) drag.current = { kind: "pin", id: p.id, off: [c[0] - p.x, c[1] - p.y], sx: e.clientX, sy: e.clientY };
  }

  function vertexDown(e, z, idx) {
    e.stopPropagation();
    suppress.current = true;
    if (mode !== "zones" || tool !== "select") return;
    if (e.altKey) {                                   // alt-click deletes
      if (z.polygon.length > 3) {
        const next = z.polygon.filter((_, i) => i !== idx);
        onCommit && onCommit(z.id, next, z.polygon);
      }
      return;
    }
    const orig = z.polygon.map((p) => [...p]);
    onSelectZone && onSelectZone(z.id);
    onActiveVertex && onActiveVertex({ id: z.id, idx });
    drag.current = { kind: "vertex", id: z.id, idx, orig, preEdit: orig };
    moved.current = false;
  }

  function midpointDown(e, z, idx) {
    e.stopPropagation();
    suppress.current = true;
    if (mode !== "zones" || tool !== "select") return;
    const a = z.polygon[idx], b = z.polygon[(idx + 1) % z.polygon.length];
    const mid = [Math.round((a[0] + b[0]) / 2), Math.round((a[1] + b[1]) / 2)];
    const preEdit = z.polygon.map((p) => [...p]);
    const next = [...z.polygon.slice(0, idx + 1), mid, ...z.polygon.slice(idx + 1)];
    onSelectZone && onSelectZone(z.id);
    onPreview && onPreview(z.id, next);
    onActiveVertex && onActiveVertex({ id: z.id, idx: idx + 1 });
    drag.current = { kind: "vertex", id: z.id, idx: idx + 1, orig: next.map((p) => [...p]), preEdit };
    moved.current = false;
  }

  function bodyDown(e, z) {
    if (mode === "view") { tapped.current = z; return; } // bubbles on, so a drag can start on a building
    e.stopPropagation();
    suppress.current = true;
    if (eyedrop) { onEyedrop && onEyedrop(z); return; }   // sample this zone's colour
    if (mode === "zones" && tool === "select") {
      const orig = z.polygon.map((p) => [...p]);
      onSelectZone && onSelectZone(z.id);
      drag.current = { kind: "body", id: z.id, orig, start: toCoords(e.clientX, e.clientY), preEdit: orig };
      moved.current = false;
    } else if (mode === "beacons" && z.id === selectedZoneId) {
      // already on this zone → clicking its body drops the beacon pin here
      const c = toCoords(e.clientX, e.clientY);
      if (c) onMapClick && onMapClick(c);
    } else {
      onZoneClick && onZoneClick(z);   // beacons (pick target zone) / edges: select target zone
    }
  }

  function rotateDown(e, z) {
    e.stopPropagation();
    suppress.current = true;
    if (mode !== "zones" || tool !== "select") return;
    const orig = z.polygon.map((p) => [...p]);
    const c = orig.reduce((a, p) => [a[0] + p[0], a[1] + p[1]], [0, 0]).map((v) => v / orig.length);
    const start = toCoords(e.clientX, e.clientY);
    if (!start) return;
    onSelectZone && onSelectZone(z.id);
    drag.current = { kind: "rotate", id: z.id, orig, preEdit: orig, c, startAng: Math.atan2(start[1] - c[1], start[0] - c[0]) };
    moved.current = false;
  }

  // scale the whole shape uniformly about its centroid (drag the scale grip)
  function scaleDown(e, z) {
    e.stopPropagation();
    suppress.current = true;
    if (mode !== "zones" || tool !== "select") return;
    const orig = z.polygon.map((p) => [...p]);
    const c = orig.reduce((a, p) => [a[0] + p[0], a[1] + p[1]], [0, 0]).map((v) => v / orig.length);
    const start = toCoords(e.clientX, e.clientY);
    if (!start) return;
    const startDist = Math.max(1e-3, Math.hypot(start[0] - c[0], start[1] - c[1]));
    onSelectZone && onSelectZone(z.id);
    drag.current = { kind: "scale", id: z.id, orig, preEdit: orig, c, startDist };
    moved.current = false;
  }

  // auto (default) label position: centroid, fanned out for twins
  function labelAutoPos(z) {
    const c0 = cent(z.polygon);
    const grp = twinGroups.get(ptsStr(z.polygon)) || [z.id];
    const pos = grp.indexOf(z.id), count = grp.length;
    return [c0[0] + (pos - (count - 1) / 2) * r(46), c0[1]];
  }

  function labelDown(e, z) {
    e.stopPropagation();
    suppress.current = true;
    if (mode !== "zones" || tool !== "select") return;
    const c = toCoords(e.clientX, e.clientY);
    if (!c) return;
    onSelectZone && onSelectZone(z.id);
    const cur = (labelPositions && labelPositions.get(z.id)) || labelAutoPos(z);
    drag.current = { kind: "label", id: z.id, offx: c[0] - cur[0], offy: c[1] - cur[1] };
    moved.current = false;
  }

  // two fingers: zoom, keeping the point between the fingers in place
  function pinchMove() {
    const [a, b] = [...touches.current.values()];
    const p = pinch.current;
    const rect = svgRef.current.getBoundingClientRect();
    const W = worldBounds(dims);
    const w = Math.min(W.w, Math.max(dims.w / 60, p.w * p.dist / (Math.hypot(a[0] - b[0], a[1] - b[1]) || 1)));
    const h = w * (dims.h / dims.w);
    const s = fill ? Math.max(rect.width / w, rect.height / h) : Math.min(rect.width / w, rect.height / h);
    const cx = p.mid[0] - ((a[0] + b[0]) / 2 - rect.left - rect.width / 2) / s;
    const cy = p.mid[1] - ((a[1] + b[1]) / 2 - rect.top - rect.height / 2) / s;
    markInteracting();
    setVb({ w, h, x: Math.max(W.x0, Math.min(W.x0 + W.w - w, cx - w / 2)), y: Math.max(W.y0, Math.min(W.y0 + W.h - h, cy - h / 2)) });
  }

  function onPointerMove(e) {
    if (touches.current.has(e.pointerId)) {
      touches.current.set(e.pointerId, [e.clientX, e.clientY]);
      if (pinch.current && touches.current.size === 2) { pinchMove(); return; }
    }
    const c = toCoords(e.clientX, e.clientY);
    if (mode === "zones" && tool === "pen") setCursor(c);
    else if (mode === "zones" && (tool === "road" || tool === "route")) {
      setCursor(avoidBuildings(c)); // rubber-band previews the snapped point
      setOverBuild(overBuilding(c));
    }
    if (drag.current || pan.current) markInteracting(); // drop the glow filter while moving
    if (drag.current) {
      if (!c) return;
      const d = drag.current;
      if (d.kind === "pin") {
        if (!d.at && Math.hypot(e.clientX - d.sx, e.clientY - d.sy) < 4) return; // still a click
        d.at = [Math.round(c[0] - d.off[0]), Math.round(c[1] - d.off[1])];
        setPinAt({ id: d.id, x: d.at[0], y: d.at[1] });
        return;
      }
      moved.current = true;
      if (d.kind === "vertex") {
        const sp = snapPoint(c, d.id);
        const next = d.orig.map((p, i) => (i === d.idx ? sp : p));
        onPreview && onPreview(d.id, next);
      } else if (d.kind === "body") {
        const dx = c[0] - d.start[0], dy = c[1] - d.start[1];
        const next = d.orig.map((p) => [p[0] + dx, p[1] + dy]);
        onPreview && onPreview(d.id, next);
      } else if (d.kind === "label") {
        const pos = [Math.round((c[0] - d.offx) * 100) / 100, Math.round((c[1] - d.offy) * 100) / 100];
        d.lastPos = pos;
        onLabelMove && onLabelMove(d.id, pos);
      } else if (d.kind === "rotate") {
        // fine, proportional control: apply only a fraction of the pointer's
        // angular travel and accumulate it, so the shape eases instead of
        // snapping to the cursor (no big jumps).
        const ROT_SENS = 0.4;
        const cur = Math.atan2(c[1] - d.c[1], c[0] - d.c[0]);
        let inc = cur - (d.prevAng != null ? d.prevAng : d.startAng);
        inc = Math.atan2(Math.sin(inc), Math.cos(inc));     // shortest step (no wrap jumps)
        d.prevAng = cur;
        d.accum = (d.accum || 0) + inc * ROT_SENS;
        let applied = d.accum;
        if (e.shiftKey) { const step = Math.PI / 12; applied = Math.round(applied / step) * step; } // Shift = 15° steps
        const next = d.orig.map((p) => rotatePt(p, d.c, applied));
        onPreview && onPreview(d.id, next);
        let dd = ((applied * 180 / Math.PI) % 360 + 360) % 360; if (dd > 180) dd -= 360; // → (-180,180]
        setRotDeg({ deg: Math.round(dd), x: c[0], y: c[1] });
      } else if (d.kind === "scale") {
        // uniform scale about the centroid → no distortion. factor = current
        // distance / start distance from the centre.
        let f = Math.hypot(c[0] - d.c[0], c[1] - d.c[1]) / d.startDist;
        f = Math.max(0.2, Math.min(f, 5));                    // clamp 20%–500%
        if (e.shiftKey) f = Math.round(f * 20) / 20;          // Shift = 5% steps
        const fx = (x) => Math.round(x * 1000) / 1000;
        const next = d.orig.map((p) => [fx(d.c[0] + (p[0] - d.c[0]) * f), fx(d.c[1] + (p[1] - d.c[1]) * f)]);
        onPreview && onPreview(d.id, next);
        setRotDeg({ deg: Math.round(f * 100), x: c[0], y: c[1], unit: "%" });
      }
      return;
    }
    if (pan.current) {
      const rect = svgRef.current.getBoundingClientRect();
      const k = fill ? Math.min(vb.w / rect.width, vb.h / rect.height) : Math.max(vb.w / rect.width, vb.h / rect.height);
      const dx = (e.clientX - pan.current.sx) * k;
      const dy = (e.clientY - pan.current.sy) * k;
      if (Math.abs(e.clientX - pan.current.sx) + Math.abs(e.clientY - pan.current.sy) > 4) moved.current = true;
      const W = worldBounds(dims);
      const x = Math.max(W.x0, Math.min(W.x0 + W.w - vb.w, pan.current.vb.x - dx));
      const y = Math.max(W.y0, Math.min(W.y0 + W.h - vb.h, pan.current.vb.y - dy));
      setVb((v) => ({ ...v, x, y }));
    }
  }

  function onPointerUp(e) {
    touches.current.delete(e.pointerId);
    if (pinch.current) { if (touches.current.size < 2) pinch.current = null; return; }
    if (rotDeg) setRotDeg(null);
    if (drag.current) {
      const d = drag.current;
      drag.current = null;
      if (d.kind === "pin") { setPinAt(null); if (d.at) onPinMove(d.id, d.at); else onPinClick && onPinClick(d.id); return; }
      if (d.kind === "label") { if (d.lastPos && onLabelCommit) onLabelCommit(d.id, d.lastPos); return; } // flush save on release
      if (moved.current) {
        const z = zones.find((zz) => zz.id === d.id);
        if (z) onCommit && onCommit(d.id, z.polygon, d.preEdit);   // persist final geometry
      } else if (d.kind === "vertex" && d.preEdit !== d.orig) {
        // midpoint insert without a drag: still commit the inserted vertex
        const z = zones.find((zz) => zz.id === d.id);
        if (z) onCommit && onCommit(d.id, z.polygon, d.preEdit);
      }
      return;
    }
    pan.current = null;
  }

  function onClick(e) {
    if (suppress.current) { suppress.current = false; return; }  // came from a handle/body press
    if (moved.current) { moved.current = false; tapped.current = null; return; }
    if (mode === "view") {
      const z = tapped.current; tapped.current = null;
      if (onMapClick) { const c = toCoords(e.clientX, e.clientY); if (c) onMapClick(c); return; }
      if (z) onZoneClick && onZoneClick(z); else onSelectZone && onSelectZone(null);
      return;
    }
    const c = toCoords(e.clientX, e.clientY);
    if (!c) return;
    if (mode === "zones" && tool === "pen") {
      // close polygon if clicking near the first point
      if (draft.length >= 3) {
        const f = draft[0];
        if (Math.hypot(f[0] - c[0], f[1] - c[1]) < r(18)) { onDraftCommit && onDraftCommit(draft); return; }
      }
      onDraftChange && onDraftChange([...draft, c]);
    } else if (mode === "zones" && (tool === "road" || tool === "route")) {
      onDraftChange && onDraftChange([...draft, avoidBuildings(c)]); // keep paths off buildings
    } else if (mode === "zones" && tool === "select") {
      onSelectZone && onSelectZone(null);            // empty click deselects
      onActiveVertex && onActiveVertex(null);
    } else {
      onMapClick && onMapClick(c);                   // beacons/calibrate
    }
  }

  function onDoubleClick() {
    const min = (tool === "road" || tool === "route") ? 2 : 3;
    if (mode === "zones" && (tool === "pen" || tool === "road" || tool === "route") && draft.length >= min) onDraftCommit && onDraftCommit(draft);
  }

  const ptsStr = (poly) => poly.map((p) => `${p[0]},${p[1]}`).join(" ");
  // smooth curve through the points (Catmull-Rom → cubic bezier) so routes with
  // a few anchors follow the road's bend instead of looking angular.
  const smoothPath = (pts) => {
    if (!pts || pts.length < 2) return "";
    if (pts.length === 2) return `M${pts[0][0]} ${pts[0][1]} L${pts[1][0]} ${pts[1][1]}`;
    let d = `M${pts[0][0]} ${pts[0][1]}`;
    for (let i = 0; i < pts.length - 1; i++) {
      const p0 = pts[i - 1] || pts[i], p1 = pts[i], p2 = pts[i + 1], p3 = pts[i + 2] || p2;
      const c1x = p1[0] + (p2[0] - p0[0]) / 6, c1y = p1[1] + (p2[1] - p0[1]) / 6;
      const c2x = p2[0] - (p3[0] - p1[0]) / 6, c2y = p2[1] - (p3[1] - p1[1]) / 6;
      d += ` C${c1x} ${c1y} ${c2x} ${c2y} ${p2[0]} ${p2[1]}`;
    }
    return d;
  };
  const cent = (poly) => { let x = 0, y = 0; for (const p of poly) { x += p[0]; y += p[1]; } return [x / poly.length, y / poly.length]; };
  const editing = mode === "zones" && tool === "select";
  // measurement grid: spacing auto-scales so cells stay ~64px on screen
  const gStep = grid ? niceStep(64 * unitPerPx) : 0;

  // per-edge length labels (metres when calibrated, else raw units). Skips
  // edges too short to read at the current zoom, and rotates each to its edge.
  function edgeLabels(poly, closed, keyp) {
    if (!poly || poly.length < 2) return null;
    const n = poly.length;
    const segs = closed ? n : n - 1;
    const out = [];
    for (let i = 0; i < segs; i++) {
      const a = poly[i], b = poly[(i + 1) % n];
      const dx = b[0] - a[0], dy = b[1] - a[1];
      const lenU = Math.hypot(dx, dy);
      if (lenU / unitPerPx < 26) continue;               // too short on screen → skip
      const mx = (a[0] + b[0]) / 2, my = (a[1] + b[1]) / 2;
      let ang = Math.atan2(dy, dx) * 180 / Math.PI;
      if (ang > 90) ang -= 180; else if (ang < -90) ang += 180; // keep upright
      const label = metresPerUnit ? `${(lenU * metresPerUnit).toFixed(1)}m` : `${Math.round(lenU)}u`;
      out.push(
        <text key={`${keyp}${i}`} x={mx} y={my} fontSize={r(11)} fill="#fff"
          stroke="#0b0f14" strokeWidth={r(2.6)} paintOrder="stroke" textAnchor="middle" dominantBaseline="central"
          transform={`rotate(${ang} ${mx} ${my})`} style={{ pointerEvents: "none", userSelect: "none" }}>
          {label}
        </text>
      );
    }
    return out;
  }

  // group zones that share an identical outline (twins) so we can stack labels
  const twinGroups = useMemo(() => {
    const m = new Map();
    for (const z of zones) {
      if (!Array.isArray(z.polygon) || z.polygon.length < 3) continue;
      const k = ptsStr(z.polygon);
      if (!m.has(k)) m.set(k, []);
      m.get(k).push(z.id);
    }
    return m;
  }, [zones]);

  // 3D mode: distinct block colours, so wall/roof gradients are shared (one per
  // colour) instead of one <defs> per building — far fewer SVG nodes on zoom.
  const colorKey = (c) => String(c || "").replace(/[^a-z0-9]/gi, "");
  const block3dColors = useMemo(() => {
    if (!threeD) return [];
    const set = new Set();
    for (const z of zones) {
      if (!Array.isArray(z.polygon) || z.polygon.length < 3) continue;
      const nm = (z.name || "").toLowerCase();
      if (nm.startsWith("road") || nm.startsWith("route")) continue;
      set.add(amenityColors.get(z.kind ? z.kind.trim().toLowerCase() : nm) || "#2ee06a");
    }
    return [...set];
  }, [zones, amenityColors, threeD]);

  // is a polygon's bbox within (a margin of) the current viewport? Used to cull
  // off-screen zones/labels when zoomed in — keeps zoom/pan smooth.
  const inViewport = (poly) => {
    if (!Array.isArray(poly) || !poly.length) return false;
    const mx = vb.w * 0.08, my = vb.h * 0.08;
    let aX = Infinity, bX = -Infinity, aY = Infinity, bY = -Infinity;
    for (const p of poly) { if (p[0] < aX) aX = p[0]; if (p[0] > bX) bX = p[0]; if (p[1] < aY) aY = p[1]; if (p[1] > bY) bY = p[1]; }
    return !(bX < vb.x - mx || aX > vb.x + vb.w + mx || bY < vb.y - my || aY > vb.y + vb.h + my);
  };

  // report zoom + grid cell size up to the page (rendered as an HTML chip that
  // can't be hidden behind the floating sidebars, unlike an in-SVG corner HUD)
  useEffect(() => {
    onView && onView({
      zoom: dims.w / vb.w,
      gridStep: gStep,
      metresPerCell: gStep && metresPerUnit ? Math.round(gStep * metresPerUnit) : null,
    });
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [vb.w, gStep, metresPerUnit, dims.w]);

  // Visible zones in paint order. The 3D depth key (max screen-y, "closest to
  // viewer") is computed once per zone here — doing it inside the sort
  // comparator re-spread each polygon on every comparison, which made wheel
  // zoom sluggish in 3D.
  const paintZones = useMemo(() => {
    const vis = zones.filter((z) => z.id === selectedZoneId || (highlightIds && highlightIds.has(z.id)) || inViewport(z.polygon));
    const depth = threeD ? new Map(vis.map((z) => {
      let m = -Infinity;
      if (Array.isArray(z.polygon)) for (const p of z.polygon) if (p[1] > m) m = p[1];
      return [z.id, m === -Infinity ? 0 : m];
    })) : null;
    return vis.sort((a, b) => {
      const sa = a.id === selectedZoneId, sb = b.id === selectedZoneId;
      if (sa !== sb) return sa ? 1 : -1;
      // 3D: painter's order — buildings lower on screen (closer) paint last
      if (threeD) {
        const ay = depth.get(a.id), by = depth.get(b.id);
        if (ay !== by) return ay - by;
      }
      return (a.z_order || 0) - (b.z_order || 0);
    });
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [zones, selectedZoneId, highlightIds, threeD, vb]);

  // View mode: labels in one layer above the buildings, biggest buildings
  // first, leaving out those that would cover another label.
  const viewLabels = () => {
    if (mode !== "view") return null;
    const taken = [], out = [], px = unitPerPx;
    const first = (z) => z.id === selectedZoneId || (highlightIds && highlightIds.has(z.id));
    const items = paintZones
      .filter((z) => z.name && Array.isArray(z.polygon) && z.polygon.length >= 3 && !/^(road|route)/i.test(z.name))
      .map((z) => {
        const xs = z.polygon.map((p) => p[0]), ys = z.polygon.map((p) => p[1]);
        return { z, w: Math.max(...xs) - Math.min(...xs), h: Math.max(...ys) - Math.min(...ys) };
      })
      .sort((a, b) => first(b.z) - first(a.z) || b.w * b.h - a.w * a.h);
    for (const { z, w, h } of items) {
      const [code, ...rest] = z.name.split("—").map((t) => t.trim());
      const lit = first(z);
      const size = Math.max(11, Math.min(Math.min(w, h) / px * 0.16, 26));
      const small = Math.max(11, size * 0.55);
      const title = rest.join(" — ");
      const sub = title && (lit || title.length * small * 0.56 < w / px) ? title : "";
      const [cx, cy0] = (labelPositions && labelPositions.get(z.id)) || labelAutoPos(z);
      const cy = threeD && !GROUND_SURFACES.has(effectiveSurface(z, surfaceDefaults)) ? cy0 - Math.min(r(15), 24) : cy0;
      const hw = Math.max(code.length * size, sub.length * small) * 0.3 + 3, hh = (size + (sub ? small * 1.2 : 0)) / 2 + 2;
      const box = [cx / px - hw, cy / px - hh, cx / px + hw, cy / px + hh];
      if (!lit && taken.some((t) => box[0] < t[2] && box[2] > t[0] && box[1] < t[3] && box[3] > t[1])) continue;
      taken.push(box);
      const y = sub ? cy - r(small * 0.6) : cy;
      const style = { paintOrder: "stroke", stroke: "#0b0f14", strokeWidth: r(3) };
      out.push(
        <g key={`vl${z.id}`} fill="#fff" textAnchor="middle" dominantBaseline="central">
          <text x={cx} y={y} fontSize={r(size)} fontWeight="600" style={style}>{code}</text>
          {sub && <text x={cx} y={y + r(size * 0.5 + small * 0.75)} fontSize={r(small)} style={style}>{sub}</text>}
        </g>
      );
    }
    return <g style={{ pointerEvents: "none", userSelect: "none" }}>{out}</g>;
  };

  return (
    <svg
      ref={svgRef}
      viewBox={`${vb.x} ${vb.y} ${vb.w} ${vb.h}`}
      preserveAspectRatio={fill ? "xMidYMid slice" : "xMidYMid meet"}
      className={`${fill ? "w-full h-full" : "max-h-[92vh] w-auto"} touch-none`}
      style={{ ...(fill ? {} : { aspectRatio: `${dims.w} / ${dims.h}` }), background: "#0b0f14", cursor: eyedrop ? "copy" : crosshair || tool === "pen" ? "crosshair" : "default", overscrollBehavior: "contain" }}
      onPointerDown={bgPointerDown}
      onPointerMove={onPointerMove}
      onPointerUp={onPointerUp}
      onPointerLeave={onPointerUp}
      onClick={onClick}
      onDoubleClick={onDoubleClick}
    >
      {/* ground-surface textures (flat, not extruded). Add a <pattern> here to
          extend the library; reference it from SURFACES below. */}
      <defs>
        <pattern id="surf-sand" patternUnits="userSpaceOnUse" width="42" height="42">
          <rect width="42" height="42" fill="#c7b27f" />
          <circle cx="7" cy="9" r="2.3" fill="#a8945e" /><circle cx="24" cy="6" r="1.6" fill="#e0cf99" />
          <circle cx="34" cy="16" r="2" fill="#a8945e" /><circle cx="15" cy="23" r="2.5" fill="#b39e6a" />
          <circle cx="30" cy="30" r="1.8" fill="#e0cf99" /><circle cx="6" cy="34" r="2" fill="#a8945e" />
          <circle cx="39" cy="38" r="1.4" fill="#b39e6a" /><circle cx="20" cy="39" r="1.4" fill="#e0cf99" />
        </pattern>
        <pattern id="surf-gravel" patternUnits="userSpaceOnUse" width="40" height="40">
          <rect width="40" height="40" fill="#8f8f86" />
          <circle cx="6" cy="8" r="2.6" fill="#6c6c64" /><circle cx="22" cy="6" r="1.8" fill="#b3b3aa" />
          <circle cx="33" cy="15" r="2.2" fill="#6c6c64" /><circle cx="14" cy="22" r="2.8" fill="#7d7d74" />
          <circle cx="29" cy="29" r="2" fill="#b3b3aa" /><circle cx="6" cy="33" r="2.2" fill="#6c6c64" />
          <circle cx="37" cy="36" r="1.6" fill="#7d7d74" />
        </pattern>
        <pattern id="surf-asphalt" patternUnits="userSpaceOnUse" width="36" height="36">
          <rect width="36" height="36" fill="#33373d" />
          <circle cx="6" cy="7" r="1.6" fill="#454a52" /><circle cx="20" cy="5" r="1.2" fill="#2a2d33" />
          <circle cx="30" cy="13" r="1.5" fill="#454a52" /><circle cx="12" cy="20" r="1.3" fill="#3c4047" />
          <circle cx="26" cy="26" r="1.5" fill="#2a2d33" /><circle cx="5" cy="30" r="1.4" fill="#454a52" />
          <circle cx="33" cy="31" r="1.1" fill="#3c4047" />
        </pattern>
        <pattern id="surf-grass" patternUnits="userSpaceOnUse" width="34" height="34">
          <rect width="34" height="34" fill="#3c7a36" />
          <path d="M6 12v-5M7 12l2-4M5 12l-2-4" stroke="#2f6b2c" strokeWidth="1" fill="none" />
          <path d="M20 9v-5M21 9l2-4M19 9l-2-4" stroke="#4f9445" strokeWidth="1" fill="none" />
          <path d="M27 24v-5M28 24l2-4M26 24l-2-4" stroke="#2f6b2c" strokeWidth="1" fill="none" />
          <path d="M12 28v-5M13 28l2-4M11 28l-2-4" stroke="#4f9445" strokeWidth="1" fill="none" />
        </pattern>
      </defs>

      {/* shared 3D gradients — one set per distinct colour (not per building) */}
      {threeD && (
        <defs>
          <linearGradient id="sheen3d" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stopColor="#ffffff" stopOpacity="0.32" />
            <stop offset="55%" stopColor="#ffffff" stopOpacity="0" />
          </linearGradient>
          {block3dColors.map((col) => {
            const k = colorKey(col);
            return (
              <linearGradient key={`r${k}`} id={`roof3d-${k}`} x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stopColor={shade(col, 1.55)} stopOpacity="0.7" />
                <stop offset="45%" stopColor={col} stopOpacity="0.42" />
                <stop offset="100%" stopColor={shade(col, 0.8)} stopOpacity="0.52" />
              </linearGradient>
            );
          })}
        </defs>
      )}

      {roadsInner &&<g className="roads-base" style={{ pointerEvents: "none" }} dangerouslySetInnerHTML={{ __html: roadsInner }} />}

      {/* measurement grid — minor + major lines with coordinate labels */}
      {grid && gStep > 0 && (() => {
        const x0 = Math.ceil(vb.x / gStep) * gStep;
        const y0 = Math.ceil(vb.y / gStep) * gStep;
        const xs = [], ys = [];
        for (let x = x0; x <= vb.x + vb.w; x += gStep) xs.push(x);
        for (let y = y0; y <= vb.y + vb.h; y += gStep) ys.push(y);
        const isMaj = (v) => ((Math.round(v / gStep) % 5) + 5) % 5 === 0;
        const lbl = (u) => (metresPerUnit ? `${Math.round(u * metresPerUnit)}m` : `${Math.round(u)}`);
        return (
          <g style={{ pointerEvents: "none" }}>
            {xs.map((x) => { const M = isMaj(x); return (
              <line key={`gx${x}`} x1={x} y1={vb.y} x2={x} y2={vb.y + vb.h}
                stroke="#00C6DE" strokeOpacity={M ? 0.24 : 0.09} strokeWidth={r(M ? 1 : 0.6)} />); })}
            {ys.map((y) => { const M = isMaj(y); return (
              <line key={`gy${y}`} x1={vb.x} y1={y} x2={vb.x + vb.w} y2={y}
                stroke="#00C6DE" strokeOpacity={M ? 0.24 : 0.09} strokeWidth={r(M ? 1 : 0.6)} />); })}
            {xs.filter(isMaj).map((x) => (
              <text key={`tx${x}`} x={x + r(2)} y={visY + r(11)} fontSize={r(9)} fill="#00C6DE" fillOpacity={0.55} style={{ userSelect: "none" }}>{lbl(x)}</text>))}
            {ys.filter(isMaj).map((y) => (
              <text key={`ty${y}`} x={visX + r(2)} y={y - r(3)} fontSize={r(9)} fill="#00C6DE" fillOpacity={0.55} style={{ userSelect: "none" }}>{lbl(y)}</text>))}
          </g>
        );
      })()}

      {/* paint by z_order (higher = front); the selected zone always on top for editing */}
      {paintZones.map((z) => {
        if (!Array.isArray(z.polygon) || z.polygon.length < 2) return null;
        const sel = z.id === selectedZoneId;
        // twins share an outline → stack their labels so both read
        const twinGroup = z.polygon.length >= 3 ? (twinGroups.get(ptsStr(z.polygon)) || [z.id]) : [z.id];
        const twinPos = twinGroup.indexOf(z.id), twinCount = twinGroup.length;
        const clickable = mode === "view" || mode === "beacons" || mode === "edges" || editing;
        const nm = (z.name || "").toLowerCase();
        const isRoad = nm.startsWith("road");
        const isRoute = nm.startsWith("route");
        if (isRoute) {
          const d = smoothPath(z.polygon);
          const a = z.polygon[0], b = z.polygon[z.polygon.length - 1];
          return (
            <g key={z.id}>
              {/* casing + Google-blue route line (sits inside the road) */}
              <path d={d} fill="none" stroke="#1a3b66" strokeWidth={18} strokeLinecap="round" strokeLinejoin="round"
                style={{ pointerEvents: clickable ? "auto" : "none", cursor: editing ? "move" : "pointer" }} onPointerDown={(e) => bodyDown(e, z)}>
                <title>{z.name}</title>
              </path>
              <path d={d} fill="none" stroke={sel ? "#ffc107" : "#4285F4"} strokeWidth={11} strokeLinecap="round" strokeLinejoin="round" style={{ pointerEvents: "none" }} />
              {/* traveling dot */}
              <circle r={9} fill="#fff" stroke="#4285F4" strokeWidth={3} style={{ pointerEvents: "none" }}>
                <animateMotion dur="4s" repeatCount="indefinite" path={d} rotate="auto" />
              </circle>
              {/* A origin / B destination pins */}
              <g style={{ pointerEvents: "none" }}>
                <circle cx={a[0]} cy={a[1]} r={26} fill="#34A853" stroke="#fff" strokeWidth={5} />
                <text x={a[0]} y={a[1] + 9} fontSize={28} fill="#fff" fontWeight="bold" textAnchor="middle">A</text>
                <circle cx={b[0]} cy={b[1]} r={26} fill="#EA4335" stroke="#fff" strokeWidth={5} />
                <text x={b[0]} y={b[1] + 9} fontSize={28} fill="#fff" fontWeight="bold" textAnchor="middle">B</text>
              </g>
            </g>
          );
        }
        if (isRoad) {
          if (hideRoads && !sel) return null;             // hidden drawn roads (toggle)
          // selected: a thin editable centerline (see the basemap + handles, not a
          // fat amber blob); unselected: a slimmer overlay that fits the road.
          return (
            <path key={z.id} d={smoothPath(z.polygon)} fill="none"
              stroke={sel ? "#ffc107" : "#6b8cae"} strokeWidth={sel ? 16 : 40} strokeLinecap="round" strokeLinejoin="round"
              opacity={sel ? 1 : 0.5}
              style={{ pointerEvents: clickable ? "auto" : "none", cursor: editing ? "move" : "pointer" }}
              onPointerDown={(e) => bodyDown(e, z)}>
              <title>{z.name}</title>
            </path>
          );
        }
        if (z.polygon.length < 3) return null;
        const c = cent(z.polygon);
        // colour by kind (e.g. "gate") so a uniquely-named amenity keeps its colour
        const aColor = amenityColors.get(z.kind ? z.kind.trim().toLowerCase() : nm);
        const pulsing = sel || (highlightIds && highlightIds.has(z.id));
        // glow/stroke colour: the zone's own colour (the pulse marks it selected)
        const baseCol = aColor || "#2ee06a";
        // when pulsing the fill is solid so the CSS animation drives its opacity
        const fillCol = pulsing ? baseCol : aColor ? `${aColor}6B` : "rgba(34,177,76,0.38)";
        // ground surfaces (sand/gravel/asphalt/grass) render flat & textured — never extruded
        const surf = effectiveSurface(z, surfaceDefaults);
        if (GROUND_SURFACES.has(surf)) {
          const manual = labelPositions && labelPositions.get(z.id);
          const lx = manual ? manual[0] : c[0] + (twinPos - (twinCount - 1) / 2) * r(46);
          const ly = manual ? manual[1] : c[1];
          return (
            <g key={z.id} style={{ pointerEvents: clickable ? "auto" : "none", cursor: editing ? "move" : "pointer" }} onPointerDown={(e) => bodyDown(e, z)}>
              <polygon points={ptsStr(z.polygon)} fill={`url(#surf-${surf})`} fillOpacity="0.9"
                stroke={sel ? "#ffc107" : "#000"} strokeOpacity={sel ? 1 : 0.35}
                strokeWidth={r(sel ? 2.5 : 1)} strokeDasharray={sel ? undefined : `${r(5)} ${r(3)}`}>
                <title>{z.name}</title>
              </polygon>
              {mode !== "view" && <text x={lx} y={ly} fontSize={labelFont(z.polygon)} fill="#fff" textAnchor="middle" dominantBaseline="central"
                style={{ pointerEvents: "none", userSelect: "none", paintOrder: "stroke", stroke: "#0b0f14", strokeWidth: r(2.4) }}>
                {z.name.split("—")[0].trim()}
              </text>}
            </g>
          );
        }
        // 3D mode: extrude blocks — the selected one stays 3D too (glowing roof)
        if (threeD) {
          const H = mode === "view" ? Math.min(r(15), 24) : r(15);                                  // wall height (~constant screen px)
          const col = aColor || "#2ee06a";
          const k = colorKey(col);
          const n = z.polygon.length;
          const top = z.polygon.map((p) => [p[0], p[1] - H]);
          // directional shading: bucket walls into front- vs side-facing so the
          // corner between them shows a value step (and merge each into one path).
          let frontD = "", sideD = "";
          for (let i = 0; i < n; i++) {
            const p = z.polygon[i], q = z.polygon[(i + 1) % n];
            let nx = q[1] - p[1], ny = -(q[0] - p[0]);          // edge normal
            const mx = (p[0] + q[0]) / 2, my = (p[1] + q[1]) / 2;
            if ((mx - c[0]) * nx + (my - c[1]) * ny < 0) { nx = -nx; ny = -ny; } // outward
            const down = ny / (Math.hypot(nx, ny) || 1);         // +1 = faces viewer (front)
            const seg = `M${p[0]} ${p[1]}L${q[0]} ${q[1]}L${q[0]} ${q[1] - H}L${p[0]} ${p[1] - H}Z`;
            if (down >= 0.25) frontD += seg; else sideD += seg;
          }
          return (
            <g key={z.id} style={{ pointerEvents: clickable ? "auto" : "none", cursor: editing ? "move" : "pointer" }} onPointerDown={(e) => bodyDown(e, z)}>
              {sideD && <path d={sideD} fill={shade(col, 0.5)} fillOpacity="0.6" stroke={shade(col, 0.28)} strokeOpacity="0.55" strokeWidth={r(0.5)} strokeLinejoin="round" />}
              {frontD && <path d={frontD} fill={shade(col, 0.85)} fillOpacity="0.55" stroke={shade(col, 0.28)} strokeOpacity="0.55" strokeWidth={r(0.5)} strokeLinejoin="round" />}
              {/* glass roof: tinted gradient; selected → amber rim + neon pulse glow */}
              <polygon className={pulsing && !interacting ? "sel-pulse" : undefined} points={ptsStr(top)} fill={`url(#roof3d-${k})`}
                stroke={pulsing ? shade(col, 1.5) : "#ffffff"} strokeOpacity={pulsing ? 1 : 0.5} strokeWidth={r(pulsing ? 2 : 1)}
                style={pulsing ? { "--glow": col } : undefined}>
                <title>{mode === "view" ? z.name : `${z.name} (major ${z.major})`}</title>
              </polygon>
              <polygon points={ptsStr(top)} fill="url(#sheen3d)" style={{ pointerEvents: "none" }} />
              {mode !== "view" && (() => {
                // same label placement as flat mode (manual spot or twin fan), lifted onto the roof
                const manual = labelPositions && labelPositions.get(z.id);
                const lx = manual ? manual[0] : c[0] + (twinPos - (twinCount - 1) / 2) * r(46);
                const ly = (manual ? manual[1] : c[1]) - H;
                return (
                  <text x={lx} y={ly} fontSize={labelFont(z.polygon)} fill="#fff" textAnchor="middle" dominantBaseline="central"
                    style={{ pointerEvents: "none", userSelect: "none", paintOrder: "stroke", stroke: "#0b0f14", strokeWidth: r(2.4) }}>
                    {z.name.split("—")[0].trim()}
                  </text>
                );
              })()}
            </g>
          );
        }
        return (
          <g key={z.id}>
            <polygon
              className={pulsing && !interacting ? "sel-pulse" : undefined}
              points={ptsStr(z.polygon)}
              fill={fillCol}
              stroke={pulsing ? shade(baseCol, 1.45) : baseCol} strokeWidth={r(pulsing ? 3 : 2)}
              style={{ pointerEvents: clickable ? "auto" : "none", cursor: editing ? "move" : "pointer", "--glow": baseCol }}
              onPointerDown={(e) => bodyDown(e, z)}
            >
              <title>{mode === "view" ? z.name : `${z.name} (major ${z.major})`}</title>
            </polygon>
            {mode !== "view" && (() => {
              const manual = labelPositions && labelPositions.get(z.id);
              const lx = manual ? manual[0] : c[0] + (twinPos - (twinCount - 1) / 2) * r(46);
              const ly = manual ? manual[1] : c[1];
              return (
                <text x={lx} y={ly} fontSize={labelFont(z.polygon)} fill="#fff" textAnchor="middle" dominantBaseline="central"
                  onPointerDown={editing ? (e) => labelDown(e, z) : undefined}
                  style={{ pointerEvents: editing ? "auto" : "none", cursor: editing ? "move" : "default", userSelect: "none" }}>
                  {z.name.split("—")[0].trim()}
                </text>
              );
            })()}
          </g>
        );
      })}

      {!(navGraph && routePath) && viewLabels()}

      {/* edit handles for the selected zone */}
      {editing && selectedZoneId != null && zones.filter((z) => z.id === selectedZoneId && Array.isArray(z.polygon)).map((z) => (
        <g key={`h${z.id}`}>
          {/* edge midpoint "+" handles (large invisible hit area for easy grabbing) */}
          {z.polygon.map((p, i) => {
            const q = z.polygon[(i + 1) % z.polygon.length];
            const m = [(p[0] + q[0]) / 2, (p[1] + q[1]) / 2];
            return (
              <g key={`m${i}`} style={{ cursor: "copy" }} onPointerDown={(e) => midpointDown(e, z, i)}>
                <circle cx={m[0]} cy={m[1]} r={r(16)} fill="transparent" />
                <circle cx={m[0]} cy={m[1]} r={r(6)} fill="#0b0f14" stroke="#1e88e5" strokeWidth={r(2)} />
                <text x={m[0]} y={m[1] + r(4)} fontSize={r(11)} fill="#1e88e5" textAnchor="middle" style={{ pointerEvents: "none" }}>+</text>
              </g>
            );
          })}
          {/* square vertex handles (large invisible hit area) */}
          {z.polygon.map((p, i) => {
            const act = activeVertex && activeVertex.id === z.id && activeVertex.idx === i;
            const tagged = beaconVertexSet && z.id === beaconVertexZoneId && beaconVertexSet.has(i);
            const s = r(act ? 15 : 12);
            return (
              <g key={`v${i}`} style={{ cursor: "grab" }} onPointerDown={(e) => vertexDown(e, z, i)}>
                <circle cx={p[0]} cy={p[1]} r={r(18)} fill="transparent" />
                <rect x={p[0] - s / 2} y={p[1] - s / 2} width={s} height={s} rx={r(2)}
                  fill={act ? "#ffc107" : (tagged ? "#e91e63" : "#fff")} stroke={tagged ? "#fff" : "#1e88e5"} strokeWidth={r(2)} />
                {act && z.polygon.length > 3 && (
                  <g style={{ cursor: "pointer" }}
                     onPointerDown={(e) => { e.stopPropagation(); suppress.current = true; onDeleteVertex && onDeleteVertex(z.id, i); }}>
                    <circle cx={p[0] + r(16)} cy={p[1] - r(16)} r={r(9)} fill="#e5484d" stroke="#fff" strokeWidth={r(1.5)} />
                    <line x1={p[0] + r(13)} y1={p[1] - r(19)} x2={p[0] + r(19)} y2={p[1] - r(13)} stroke="#fff" strokeWidth={r(1.6)} strokeLinecap="round" />
                    <line x1={p[0] + r(19)} y1={p[1] - r(19)} x2={p[0] + r(13)} y2={p[1] - r(13)} stroke="#fff" strokeWidth={r(1.6)} strokeLinecap="round" />
                  </g>
                )}
              </g>
            );
          })}
          {/* rotation anchor — above the selection, spins the whole shape */}
          {(() => {
            let mnx = Infinity, mny = Infinity, mxx = -Infinity;
            for (const p of z.polygon) { mnx = Math.min(mnx, p[0]); mny = Math.min(mny, p[1]); mxx = Math.max(mxx, p[0]); }
            const hx = (mnx + mxx) / 2, hy = mny - r(42);
            return (
              <g style={{ cursor: "grab" }} onPointerDown={(e) => rotateDown(e, z)}>
                <line x1={hx} y1={mny} x2={hx} y2={hy + r(10)} stroke="#ffc107" strokeWidth={r(1.5)} strokeDasharray={`${r(3)} ${r(3)}`} style={{ pointerEvents: "none" }} />
                <circle cx={hx} cy={hy} r={r(18)} fill="transparent" />
                <circle cx={hx} cy={hy} r={r(10)} fill="#ffc107" stroke="#fff" strokeWidth={r(2)} />
                <text x={hx} y={hy + r(4.5)} fontSize={r(13)} fill="#1a1200" textAnchor="middle" style={{ pointerEvents: "none", userSelect: "none" }}>↻</text>
              </g>
            );
          })()}
          {/* scale grip — drag to resize the whole shape uniformly about its centre */}
          {(() => {
            let mxx = -Infinity, mxy = -Infinity;
            for (const p of z.polygon) { mxx = Math.max(mxx, p[0]); mxy = Math.max(mxy, p[1]); }
            const gx = mxx + r(16), gy = mxy + r(16);
            return (
              <g style={{ cursor: "nwse-resize" }} onPointerDown={(e) => scaleDown(e, z)}>
                <circle cx={gx} cy={gy} r={r(18)} fill="transparent" />
                <circle cx={gx} cy={gy} r={r(10)} fill="#22d3ee" stroke="#fff" strokeWidth={r(2)} />
                <g stroke="#06212a" strokeWidth={r(1.8)} strokeLinecap="round" strokeLinejoin="round" fill="none" style={{ pointerEvents: "none" }}>
                  <line x1={gx - r(5)} y1={gy - r(5)} x2={gx + r(5)} y2={gy + r(5)} />
                  <polyline points={`${gx + r(1)},${gy + r(5)} ${gx + r(5)},${gy + r(5)} ${gx + r(5)},${gy + r(1)}`} />
                  <polyline points={`${gx - r(1)},${gy - r(5)} ${gx - r(5)},${gy - r(5)} ${gx - r(5)},${gy - r(1)}`} />
                </g>
              </g>
            );
          })()}
        </g>
      ))}

      {/* per-edge dimension labels (toggle) */}
      {showDims && zones.map((z) => {
        // only label zones currently on screen — at high zoom that's a handful
        // of labels instead of ~900.
        if (!Array.isArray(z.polygon) || z.polygon.length < 2 || !inViewport(z.polygon)) return null;
        const nm = (z.name || "").toLowerCase();
        if (hideRoads && nm.startsWith("road")) return null; // no labels for hidden roads
        const open = nm.startsWith("road") || nm.startsWith("route") || z.polygon.length < 3;
        return <g key={`dim${z.id}`}>{edgeLabels(z.polygon, !open, `e${z.id}-`)}</g>;
      })}
      {showDims && draft.length >= 2 && <g>{edgeLabels(draft, false, "ed-")}</g>}

      {/* highlight the edge whose panel input is hovered/focused, with its number */}
      {activeEdge && (() => {
        const z = zones.find((x) => x.id === activeEdge.id);
        if (!z || !Array.isArray(z.polygon) || z.polygon.length < 2) return null;
        const n = z.polygon.length;
        const a = z.polygon[activeEdge.idx], b = z.polygon[(activeEdge.idx + 1) % n];
        if (!a || !b) return null;
        const mx = (a[0] + b[0]) / 2, my = (a[1] + b[1]) / 2;
        return (
          <g style={{ pointerEvents: "none" }}>
            <line x1={a[0]} y1={a[1]} x2={b[0]} y2={b[1]} stroke="#22d3ee" strokeWidth={r(6)} strokeLinecap="round" opacity={0.9} />
            <circle cx={mx} cy={my} r={r(11)} fill="#22d3ee" stroke="#0b0f14" strokeWidth={r(2.5)} />
            <text x={mx} y={my} fontSize={r(12)} fontWeight="700" fill="#0b0f14" textAnchor="middle" dominantBaseline="central" style={{ userSelect: "none" }}>{activeEdge.idx + 1}</text>
          </g>
        );
      })()}

      {/* live angle readout while rotating */}
      {rotDeg && (
        <g style={{ pointerEvents: "none" }}>
          <rect x={rotDeg.x + r(14)} y={rotDeg.y - r(28)} width={r(50)} height={r(20)} rx={r(4)}
            fill="rgba(11,15,20,0.88)" stroke="#ffc107" strokeWidth={r(1)} />
          <text x={rotDeg.x + r(39)} y={rotDeg.y - r(14)} fontSize={r(12)} fill="#ffc107" textAnchor="middle">{rotDeg.deg}{rotDeg.unit || "°"}</text>
        </g>
      )}

      {/* beacons */}
      {beacons.map((b) => b._px ? (
        <g key={b.id} style={{ cursor: "pointer" }}
           onPointerDown={(e) => {
             if (e.button === 2) return; // right-click handled by onContextMenu
             e.stopPropagation(); suppress.current = true;
             // Alt/⌘-click deletes; plain click zooms to it
             if (e.altKey || e.metaKey) onBeaconDelete && onBeaconDelete(b);
             else onBeaconClick && onBeaconClick(b);
           }}
           onContextMenu={(e) => { e.preventDefault(); e.stopPropagation(); suppress.current = true; onBeaconDelete && onBeaconDelete(b); }}>
          <circle cx={b._px[0]} cy={b._px[1]} r={r(16)} fill="transparent" />
          <circle cx={b._px[0]} cy={b._px[1]} r={r(8)} fill="#e91e63" stroke="#fff" strokeWidth={r(2)} />
          <text x={b._px[0] + r(11)} y={b._px[1] + r(4)} fontSize={r(15)} fill="#ff9ec4">{b.label || b.minor}</text>
        </g>
      ) : null)}
      {pendingBeacon && (
        <g style={{ cursor: "pointer" }}
           onPointerDown={(e) => { e.stopPropagation(); suppress.current = true; onCancelPending && onCancelPending(); }}>
          <circle cx={pendingBeacon[0]} cy={pendingBeacon[1]} r={r(16)} fill="transparent" />
          <circle cx={pendingBeacon[0]} cy={pendingBeacon[1]} r={r(8)} fill="#ff9800" stroke="#fff" strokeWidth={r(2)} />
        </g>
      )}

      {/* pen / road draft */}
      {mode === "zones" && (tool === "pen" || tool === "road" || tool === "route") && draft.length > 0 && (
        <>
          {(tool === "road" || tool === "route") && <path d={smoothPath(cursor ? [...draft, cursor] : draft)} fill="none" stroke={tool === "route" ? "#4285F4" : "#6b8cae"} strokeWidth={tool === "route" ? 12 : 40} strokeLinecap="round" strokeLinejoin="round" opacity={0.6} />}
          <polyline points={ptsStr(cursor ? [...draft, cursor] : draft)} fill={(tool === "road" || tool === "route") ? "none" : "rgba(30,136,229,0.18)"} stroke="#1e88e5" strokeWidth={r(2.5)} strokeDasharray={`${r(8)} ${r(6)}`} />
          {draft.map((p, i) => {
            if (i === 0 && tool === "pen") {
              const canClose = draft.length >= 3;
              return (
                // origin node = explicit click-to-close target (big hit area)
                <g key={i} style={{ cursor: canClose ? "pointer" : "default" }}
                   onPointerDown={(e) => { if (canClose) { e.stopPropagation(); suppress.current = true; onDraftCommit && onDraftCommit(draft); } }}>
                  <circle cx={p[0]} cy={p[1]} r={r(20)} fill="transparent" />
                  {canClose && <circle cx={p[0]} cy={p[1]} r={r(13)} fill="none" stroke="#ffc107" strokeWidth={r(2)} strokeDasharray={`${r(3)} ${r(3)}`} />}
                  <rect x={p[0] - r(6)} y={p[1] - r(6)} width={r(12)} height={r(12)} fill="#ffc107" stroke="#fff" strokeWidth={r(1.5)} />
                </g>
              );
            }
            return <rect key={i} x={p[0] - r(5)} y={p[1] - r(5)} width={r(10)} height={r(10)} fill="#1e88e5" stroke="#fff" strokeWidth={r(1)} />;
          })}
        </>
      )}

      {/* path drawing: snapped-cursor marker — red when the point was pushed off a building */}
      {mode === "zones" && (tool === "road" || tool === "route") && cursor && (
        <g style={{ pointerEvents: "none" }}>
          <circle cx={cursor[0]} cy={cursor[1]} r={r(7)} fill="none"
            stroke={overBuild ? "#ef4444" : "#22d3ee"} strokeWidth={r(2)} />
          {overBuild && <circle cx={cursor[0]} cy={cursor[1]} r={r(2.5)} fill="#ef4444" />}
        </g>
      )}

      {/* highlighted route over the graph (origin → destination) */}
      {navGraph && routePath && routePath.length > 1 && (
        <g style={{ pointerEvents: "none" }}>
          {(() => { const pts = routePath.map((id) => { const n = navGraph.nodes[id]; return n ? `${n.x},${n.y}` : ""; }).filter(Boolean).join(" "); return (
            <>
              <polyline points={pts} fill="none" stroke="#fff" strokeWidth={r(11)} strokeLinecap="round" strokeLinejoin="round" opacity={0.9} />
              <polyline points={pts} fill="none" stroke="#2563eb" strokeWidth={r(6)} strokeLinecap="round" strokeLinejoin="round" />
            </>
          ); })()}
          {(() => { const s = navGraph.nodes[routePath[0]], e = navGraph.nodes[routePath[routePath.length - 1]]; return (
            <>
              {s && <circle cx={s.x} cy={s.y} r={r(9)} fill="#22c55e" stroke="#fff" strokeWidth={r(2)} />}
              {e && <circle cx={e.x} cy={e.y} r={r(9)} fill="#ef4444" stroke="#fff" strokeWidth={r(2)} />}
            </>
          ); })()}
        </g>
      )}

      {/* nav-graph overlay: edges + nodes (beacon = pink, junction = cyan, waypoint = dark) */}
      {navGraph && showNavGraph && (
        <g style={{ pointerEvents: "none" }}>
          {navGraph.edges.map((e, i) => {
            const a = navGraph.nodes[e.a], b = navGraph.nodes[e.b];
            if (!a || !b) return null;
            // red = cuts a building · green solid = hand link · green dashed = auto bridge · cyan = road
            const kind = e.crossesBuilding ? "cross" : e.manual ? "manual" : e.bridge ? "bridge" : "road";
            const color = kind === "cross" ? "#ef4444" : (kind === "road" ? "#22d3ee" : "#22c55e");
            const dashed = kind === "cross" || kind === "bridge";
            const w = kind === "manual" ? 4 : (dashed ? 3.5 : 2.5);
            // bridges & hand links curve smoothly into each road; plain roads/crosses stay straight
            if (kind === "manual" || kind === "bridge") {
              return <path key={`ge${i}`} d={connectorPath(a, b)} fill="none" stroke={color} strokeWidth={r(w)} strokeLinecap="round" opacity={0.95} strokeDasharray={kind === "bridge" ? `${r(6)} ${r(4)}` : undefined} />;
            }
            return <line key={`ge${i}`} x1={a.x} y1={a.y} x2={b.x} y2={b.y} stroke={color} strokeWidth={r(w)} opacity={kind === "road" ? 0.7 : 0.95} strokeDasharray={dashed ? `${r(6)} ${r(4)}` : undefined} />;
          })}
          {navGraph.nodes.map((n) => {
            const junction = n.degree >= 3;
            const fill = n.beacon ? "#e91e63" : (junction ? "#22d3ee" : "#0b0f14");
            const rad = n.beacon ? r(7) : (junction ? r(6) : r(4));
            return (
              <g key={`gn${n.id}`}>
                <circle cx={n.x} cy={n.y} r={rad} fill={fill} stroke="#fff" strokeWidth={r(1.5)} />
                {n.beacon && <text x={n.x + r(10)} y={n.y + r(4)} fontSize={r(13)} fill="#ff9ec4">#{n.beacon.minor}{n.beacon.label ? ` ${n.beacon.label}` : ""}</text>}
              </g>
            );
          })}
        </g>
      )}

      {/* hand-link mode: clickable nodes to connect two roads manually */}
      {navGraph && linkMode && (
        <g>
          {navGraph.nodes.map((n) => {
            const picked = linkPick && linkPick.id === n.id;
            return (
              <g key={`lk${n.id}`} style={{ cursor: "pointer" }}
                 onPointerDown={(e) => { e.stopPropagation(); suppress.current = true; onNavNodeClick && onNavNodeClick(n); }}>
                <circle cx={n.x} cy={n.y} r={r(14)} fill="transparent" />
                <circle cx={n.x} cy={n.y} r={r(picked ? 8 : 5)} fill={picked ? "#facc15" : "rgba(250,204,21,0.35)"} stroke="#facc15" strokeWidth={r(2)} />
              </g>
            );
          })}
        </g>
      )}

      {navGraph && routePath && viewLabels()}

      {/* pins: the tip marks the spot */}
      {pins.map((p) => {
        const { x, y } = pinAt?.id === p.id ? pinAt : p;
        const on = p.id === activePin, s = on ? 1.25 : 1;
        return (
          <g key={`pin${p.id}`} transform={`translate(${x} ${y}) scale(${r(s)})`} onPointerDown={(e) => pinDown(e, p)}
            style={{ cursor: onPinMove ? "grab" : "default", pointerEvents: crosshair ? "none" : "auto" }}>
            <title>{p.title || p.label}</title>
            <path d="M0 0C-4 -8 -11 -12 -11 -20A11 11 0 0 1 11 -20C11 -12 4 -8 0 0Z" fill={p.color} stroke="#fff" strokeWidth={on ? 2.5 : 1.8} />
            <circle cx="0" cy="-20" r="4" fill="#fff" />
            <text x="0" y="-36" fontSize="11" fontWeight="700" fill="#fff" textAnchor="middle"
              style={{ paintOrder: "stroke", stroke: "#0b0f14", strokeWidth: 3.5, userSelect: "none", pointerEvents: "none" }}>{p.label}</text>
          </g>
        );
      })}
    </svg>
  );
}
