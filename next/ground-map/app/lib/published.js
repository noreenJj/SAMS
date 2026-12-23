// The published map (what the visitor apps use) -> the shapes MapCanvas draws.

const clean = (s) => String(s || "").trim();
const isPath = (name) => /^(road|route)/i.test(name);

export function adaptZones(map) {
  return (map.zones || []).map((z) => {
    const name = clean(z.name);
    return {
      // "Zone" is the editor's placeholder for a building nobody has named yet
      id: z.major, major: z.major, name: /^zone$/i.test(name) ? "" : name,
      polygon: z.polygon, kind: z.kind, surface: z.surface, z_order: z.zOrder || 0, tags: z.tags || [],
      label: z.labelPos,
    };
  });
}

const middle = (poly) => [0, 1].map((i) => poly.reduce((sum, p) => sum + p[i], 0) / poly.length);

// Named places a person can search for: { id, code, title, kind, zone, zones }.
// kinds = the service names (toilet, gate, ...). Services repeat, so each is
// told apart by the nearest named building.
export function placesFrom(zones, kinds) {
  const groups = new Map();
  for (const z of zones) {
    if (!z.name || isPath(z.name) || !Array.isArray(z.polygon) || z.polygon.length < 3) continue;
    const [a, ...rest] = z.name.split("—").map((s) => s.trim());
    const code = rest.length ? a : "", title = rest.length ? rest.join(" — ") : a;
    const kind = clean(z.kind).toLowerCase() || (kinds.has(title.toLowerCase()) ? title.toLowerCase() : "");
    // one hall drawn as several shapes is one place
    const key = code ? `${code}|${title}` : `#${z.id}`;
    if (groups.has(key)) { groups.get(key).zones.push(z); continue; }
    groups.set(key, { id: z.id, code, title, kind, zone: z, zones: [z] });
  }
  const places = [...groups.values()];
  const count = {};
  for (const p of places) count[p.title.toLowerCase()] = (count[p.title.toLowerCase()] || 0) + 1;
  const landmarks = places.filter((p) => !p.kind && count[p.title.toLowerCase()] === 1).map((p) => [p, middle(p.zone.polygon)]);
  for (const p of places) {
    if (count[p.title.toLowerCase()] === 1 || p.code) continue;
    const m = middle(p.zone.polygon);
    let best = null, d = Infinity;
    for (const [l, c] of landmarks) { const x = Math.hypot(c[0] - m[0], c[1] - m[1]); if (x < d) { d = x; best = l; } }
    if (best) p.near = best.title;
  }
  return places.sort((a, b) => a.title.localeCompare(b.title));
}

export function adaptNavGraph(g) {
  if (!g || !Array.isArray(g.nodes) || !g.nodes.length) return null;
  const at = new Map(g.nodes.map((n, i) => [n.id, i]));
  return {
    nodes: g.nodes.map((n, i) => ({ ...n, id: i })),
    edges: g.edges
      .filter((e) => at.has(e.a) && at.has(e.b))
      .map((e) => ({ a: at.get(e.a), b: at.get(e.b), dist_m: e.dist_m, crossesBuilding: e.kind === "crosses" })),
  };
}

// Publishing rebuilds colours and walking routes. In the original admin the
// hand-drawn links and custom colours lived only in one person's browser, so
// publishing from another computer would have dropped them. Start from what is
// published instead.
export function editorSeed(map) {
  const g = map.navGraph || { nodes: [], edges: [] };
  const byId = new Map(g.nodes.map((n) => [n.id, n]));
  const links = g.edges
    .filter((e) => e.kind === "manual" && byId.has(e.a) && byId.has(e.b))
    .map((e) => [e.a, e.b].map((id) => [byId.get(id).x, byId.get(id).y]));
  const longestBridge = Math.max(0, ...g.edges.filter((e) => e.kind === "bridge").map((e) => e.dist_m || 0));
  return {
    version: map.configVersion,
    colors: map.amenityColors || {},
    links,
    autoLinkM: Math.max(15, Math.ceil(longestBridge)),
  };
}
