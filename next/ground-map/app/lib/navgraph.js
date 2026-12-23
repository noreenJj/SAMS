import { segmentCrossesPoly } from "./geo";

// Build a connected navigation graph from road/route polylines.
//
//   roads     : [{ id, name, major, polygon: [[x,y],...] }]  (basemap pixels)
//   beacons   : [{ minor, major, label, _px:[x,y] }]          (basemap pixels)
//   weldPx    : merge tolerance — vertices within this distance become ONE node.
//               This is how two roads connect at a junction (their endpoints weld).
//   mpu       : metres-per-pixel; when set, edge weights are in metres.
//   buildings : [[[x,y],...], ...] building polygons — edges crossing one are flagged.
//
// Returns { nodes, edges } where
//   nodes = [{ id, x, y, degree, roads:[zoneId], beacon:{minor,major,label}|null }]
//   edges = [{ a, b, dist_px, dist_m, crossesBuilding }]  (undirected, deduped)
export function computeNavGraph(roads, beacons, weldPx = 12, mpu = null, buildings = [], bridgePx = 0) {
  const nodes = [];
  const findNode = (x, y) => {
    for (const n of nodes) if (Math.hypot(n.x - x, n.y - y) <= weldPx) return n;
    return null;
  };
  const addNode = (x, y, roadId) => {
    let n = findNode(x, y);
    if (!n) { n = { id: nodes.length, x, y, degree: 0, roads: [], beacon: null }; nodes.push(n); }
    if (!n.roads.includes(roadId)) n.roads.push(roadId);
    return n;
  };

  const edges = [];
  const seen = new Set();
  for (const road of roads) {
    const poly = road.polygon || [];
    let prev = null;
    for (const v of poly) {
      const node = addNode(v[0], v[1], road.id);
      if (prev && prev.id !== node.id) {
        const key = prev.id < node.id ? `${prev.id}-${node.id}` : `${node.id}-${prev.id}`;
        if (!seen.has(key)) {
          seen.add(key);
          const distPx = Math.hypot(node.x - prev.x, node.y - prev.y);
          const crossesBuilding = buildings.some((poly) => segmentCrossesPoly([prev.x, prev.y], [node.x, node.y], poly));
          edges.push({
            a: prev.id, b: node.id,
            dist_px: Math.round(distPx),
            dist_m: mpu ? +(distPx * mpu).toFixed(1) : null,
            crossesBuilding,
            manual: !!road.manual,
          });
          prev.degree++; node.degree++;
        }
      }
      prev = node;
    }
  }

  // stitch disconnected components together (extend roads to meet at T-junctions)
  const bridges = bridgePx > 0 ? bridgeComponents(nodes, edges, bridgePx, mpu, buildings) : 0;

  // recompute degrees from the final edge set (bridging may have split/added edges)
  for (const n of nodes) n.degree = 0;
  for (const e of edges) { nodes[e.a].degree++; nodes[e.b].degree++; }

  // attach each beacon to its nearest node (the anchor it was placed on)
  for (const b of beacons) {
    let best = null, bestD = Infinity;
    for (const n of nodes) {
      const d = Math.hypot(n.x - b._px[0], n.y - b._px[1]);
      if (d < bestD) { bestD = d; best = n; }
    }
    if (best && bestD <= weldPx) best.beacon = { minor: b.minor, major: b.major, label: b.label || "" };
  }

  return { nodes, edges, bridges, components: countComponents(nodes, edges) };
}

// ---- connectivity helpers -------------------------------------------------

// Union-find component label per node (index-aligned with nodes).
function componentsOf(nodes, edges) {
  const par = nodes.map((_, i) => i);
  const find = (x) => { while (par[x] !== x) { par[x] = par[par[x]]; x = par[x]; } return x; };
  for (const e of edges) par[find(e.a)] = find(e.b);
  return nodes.map((_, i) => find(i));
}
function countComponents(nodes, edges) {
  return new Set(componentsOf(nodes, edges)).size;
}

// Nearest point on segment a→b to p (with param t and distance).
function projectOnSeg(p, a, b) {
  const dx = b[0] - a[0], dy = b[1] - a[1], len2 = dx * dx + dy * dy;
  let t = len2 ? ((p[0] - a[0]) * dx + (p[1] - a[1]) * dy) / len2 : 0;
  t = Math.max(0, Math.min(1, t));
  const point = [a[0] + t * dx, a[1] + t * dy];
  return { point, t, dist: Math.hypot(point[0] - p[0], point[1] - p[1]) };
}
function edgeFields(ax, ay, bx, by, mpu, buildings) {
  const distPx = Math.hypot(bx - ax, by - ay);
  return {
    dist_px: Math.round(distPx),
    dist_m: mpu ? +(distPx * mpu).toFixed(1) : null,
    crossesBuilding: buildings.some((poly) => segmentCrossesPoly([ax, ay], [bx, by], poly)),
  };
}

// Repeatedly connect the closest pair of DIFFERENT components until the graph is
// one piece or no gap ≤ maxPx remains. A node is joined to the nearest point on
// another component's edge; if that point is mid-segment we split the edge and
// insert a real T-junction node. Bridges that would cross a building are skipped.
function bridgeComponents(nodes, edges, maxPx, mpu, buildings) {
  let added = 0;
  for (let iter = 0; iter < nodes.length; iter++) {
    const comp = componentsOf(nodes, edges);
    if (new Set(comp).size <= 1) break;
    let best = null; // { ni, ei, point, t, dist }
    for (let ni = 0; ni < nodes.length; ni++) {
      const n = nodes[ni];
      for (let ei = 0; ei < edges.length; ei++) {
        const e = edges[ei];
        if (comp[e.a] === comp[ni]) continue; // only bridge across components
        const pr = projectOnSeg([n.x, n.y], [nodes[e.a].x, nodes[e.a].y], [nodes[e.b].x, nodes[e.b].y]);
        if (pr.dist <= 0.5 || pr.dist > maxPx) continue;
        if (buildings.some((poly) => segmentCrossesPoly([n.x, n.y], pr.point, poly))) continue; // don't link through a building
        if (!best || pr.dist < best.dist) best = { ni, ei, point: pr.point, t: pr.t, dist: pr.dist };
      }
    }
    if (!best) break; // remaining components are farther apart than maxPx
    const e = edges[best.ei];
    let target;
    if (best.t <= 0.02) target = e.a;
    else if (best.t >= 0.98) target = e.b;
    else {
      // split edge e at the projected point → new T-junction node
      const nn = { id: nodes.length, x: best.point[0], y: best.point[1], degree: 0, roads: [...(e.roads || [])], beacon: null };
      nodes.push(nn);
      const oldB = e.b;
      e.b = nn.id; Object.assign(e, { a: e.a, b: nn.id }, edgeFields(nodes[e.a].x, nodes[e.a].y, nn.x, nn.y, mpu, buildings));
      edges.push({ a: nn.id, b: oldB, ...edgeFields(nn.x, nn.y, nodes[oldB].x, nodes[oldB].y, mpu, buildings) });
      target = nn.id;
    }
    edges.push({ a: best.ni, b: target, ...edgeFields(nodes[best.ni].x, nodes[best.ni].y, nodes[target].x, nodes[target].y, mpu, buildings), bridge: true });
    added++;
  }
  return added;
}

// Nearest graph node to an arbitrary point (for snapping a zone/click onto the graph).
export function nearestNode(graph, point) {
  let best = null, bestD = Infinity;
  for (const n of graph.nodes) {
    const d = Math.hypot(n.x - point[0], n.y - point[1]);
    if (d < bestD) { bestD = d; best = n; }
  }
  return best;
}

// Dijkstra shortest path between two node ids over the graph's weighted edges.
// Edges that cross a building get a heavy penalty so routes avoid them when an
// alternative exists (but still route if it's the only way through).
// Returns { nodes:[id...], dist, crossesBuilding } or null if disconnected.
export function shortestPath(graph, startId, endId) {
  if (startId == null || endId == null) return null;
  const { nodes, edges } = graph;
  const PENALTY = 1e7;
  const adj = nodes.map(() => []);
  for (const e of edges) {
    const base = e.dist_m != null ? e.dist_m : e.dist_px;
    const w = base + (e.crossesBuilding ? PENALTY : 0);
    adj[e.a].push({ to: e.b, w, real: base, crosses: !!e.crossesBuilding });
    adj[e.b].push({ to: e.a, w, real: base, crosses: !!e.crossesBuilding });
  }
  const dist = nodes.map(() => Infinity);
  const prev = nodes.map(() => -1);
  const done = nodes.map(() => false);
  dist[startId] = 0;
  for (let iter = 0; iter < nodes.length; iter++) {
    let u = -1, best = Infinity;
    for (let i = 0; i < nodes.length; i++) if (!done[i] && dist[i] < best) { best = dist[i]; u = i; }
    if (u === -1 || u === endId) break;
    done[u] = true;
    for (const { to, w } of adj[u]) if (dist[u] + w < dist[to]) { dist[to] = dist[u] + w; prev[to] = u; }
  }
  if (dist[endId] === Infinity) return null;
  const path = [];
  for (let at = endId; at !== -1; at = prev[at]) path.push(at);
  path.reverse();
  // real length (sum of base weights) + whether any leg still crosses a building
  let real = 0, crossesBuilding = false;
  for (let i = 1; i < path.length; i++) {
    const leg = adj[path[i - 1]].find((e) => e.to === path[i]);
    if (leg) { real += leg.real; if (leg.crosses) crossesBuilding = true; }
  }
  return { nodes: path, dist: real, crossesBuilding };
}
