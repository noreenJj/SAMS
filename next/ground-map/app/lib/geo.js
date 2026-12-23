// Pixel <-> UTM (metres) via a 2-point similarity transform.
// alpha (complex) = scale * e^{i*theta};  utm = refUtm + alpha * (pixel - refPixel)

// Derive the transform from two pixel/UTM point pairs.
//   p*px  = [x, y] in basemap pixels
//   p*utm = { e, n } in UTM metres
export function computeAlpha(p1px, p1utm, p2px, p2utm) {
  const dpx = { x: p2px[0] - p1px[0], y: p2px[1] - p1px[1] };
  const dutm = { x: p2utm.e - p1utm.e, y: p2utm.n - p1utm.n };
  const denom = dpx.x * dpx.x + dpx.y * dpx.y;
  if (denom === 0) return null;
  // alpha = dutm / dpx  (complex division)
  const alphaReal = (dutm.x * dpx.x + dutm.y * dpx.y) / denom;
  const alphaImag = (dutm.y * dpx.x - dutm.x * dpx.y) / denom;
  return {
    utmZone: "37S",
    refPixelX: p1px[0], refPixelY: p1px[1],
    refUtmEast: p1utm.e, refUtmNorth: p1utm.n,
    alphaReal, alphaImag,
  };
}

// Normalise a calibration row from the API (snake_case) to camelCase.
export function normCal(row) {
  if (!row) return null;
  return {
    utmZone: row.utm_zone,
    refPixelX: row.ref_pixel_x, refPixelY: row.ref_pixel_y,
    refUtmEast: row.ref_utm_e, refUtmNorth: row.ref_utm_n,
    alphaReal: row.alpha_real, alphaImag: row.alpha_imag,
  };
}

export function pixelToUtm([px, py], cal) {
  const dx = px - cal.refPixelX, dy = py - cal.refPixelY;
  return {
    e: cal.refUtmEast + (cal.alphaReal * dx - cal.alphaImag * dy),
    n: cal.refUtmNorth + (cal.alphaImag * dx + cal.alphaReal * dy),
  };
}

// Metres in the venue frame (relative to the calibration ref point).
export function pixelToMetres(pixel, cal) {
  const u = pixelToUtm(pixel, cal);
  return [u.e - cal.refUtmEast, u.n - cal.refUtmNorth];
}

// Inverse of pixelToMetres: venue-frame metres back to basemap pixels.
export function metresToPixel([mx, my], cal) {
  const a = cal.alphaReal, b = cal.alphaImag;
  const denom = a * a + b * b;
  if (denom === 0) return [cal.refPixelX, cal.refPixelY];
  // (mx + i my) / (a + i b)
  const dx = (mx * a + my * b) / denom;
  const dy = (my * a - mx * b) / denom;
  return [cal.refPixelX + dx, cal.refPixelY + dy];
}

// --- Roads-overlay alignment (similarity: scale + rotation + translation) ---
// Maps the roads SVG's own coordinate space onto basemap-pixel space.
export function alignMatrix(al) {
  const t = (al.rotDeg || 0) * Math.PI / 180, s = al.scale || 1;
  const a = s * Math.cos(t), b = s * Math.sin(t);
  return `matrix(${a},${b},${-b},${a},${al.tx || 0},${al.ty || 0})`;
}

// Initial guess: scale the roads viewBox to fit the basemap, centred.
export function fitAlign(vb, dims) {
  const s = Math.min(dims.w / vb.w, dims.h / vb.h);
  return { scale: s, rotDeg: 0, tx: (dims.w - s * vb.w) / 2, ty: (dims.h - s * vb.h) / 2 };
}

// Walk a polyline (pixels) dropping a point every `stepPx`, offset ±`offPx`
// perpendicular to the local direction, alternating sides — a zigzag along the
// road. Returns [[x,y], ...] in the same pixel space. `startPx` skips a lead-in.
export function zigzagAlongPolyline(poly, stepPx, offPx, startPx = 0) {
  const out = [];
  if (!Array.isArray(poly) || poly.length < 2 || stepPx <= 0) return out;
  let dist = 0, next = Math.max(0, startPx), side = 1;
  for (let i = 0; i < poly.length - 1; i++) {
    const a = poly[i], b = poly[i + 1];
    const dx = b[0] - a[0], dy = b[1] - a[1];
    const len = Math.hypot(dx, dy);
    if (len === 0) continue;
    const ux = dx / len, uy = dy / len;      // unit tangent
    const px = -uy, py = ux;                  // unit perpendicular
    while (next <= dist + len) {
      const t = next - dist;                  // metres/pixels into this segment
      const cx = a[0] + ux * t, cy = a[1] + uy * t;
      out.push([cx + px * offPx * side, cy + py * offPx * side]);
      side = -side;
      next += stepPx;
    }
    dist += len;
  }
  return out;
}

// Place points at EXPLICIT cumulative distances `cumPx` (pixels) along a
// polyline, alternating ±`offPx` perpendicular stagger by index. Used for
// measured beacon spacing: cumPx[i] = metres-from-road-start of beacon i,
// divided by metresPerUnit. Distances past the road end clamp to the end.
export function pointsAlongPolyline(poly, cumPx, offPx = 0) {
  const out = [];
  if (!Array.isArray(poly) || poly.length < 2 || !Array.isArray(cumPx)) return out;
  let total = 0;
  for (let i = 0; i < poly.length - 1; i++)
    total += Math.hypot(poly[i + 1][0] - poly[i][0], poly[i + 1][1] - poly[i][1]);
  cumPx.forEach((target, idx) => {
    const d = Math.max(0, Math.min(target, total));
    let dist = 0;
    for (let i = 0; i < poly.length - 1; i++) {
      const a = poly[i], b = poly[i + 1];
      const dx = b[0] - a[0], dy = b[1] - a[1];
      const len = Math.hypot(dx, dy);
      if (len === 0) continue;
      if (d <= dist + len || i === poly.length - 2) {
        const t = Math.max(0, Math.min(d - dist, len));
        const ux = dx / len, uy = dy / len;      // unit tangent
        const px = -uy, py = ux;                  // unit perpendicular
        const side = idx % 2 === 0 ? 1 : -1;
        out.push([a[0] + ux * t + px * offPx * side, a[1] + uy * t + py * offPx * side]);
        break;
      }
      dist += len;
    }
  });
  return out;
}

export function centroid(poly) {
  let x = 0, y = 0;
  for (const p of poly) { x += p[0]; y += p[1]; }
  return [x / poly.length, y / poly.length];
}

// --- path-vs-building geometry (basemap-pixel space) ---

// Ray-casting point-in-polygon test. poly = [[x,y],...] (closed implicitly).
export function pointInPoly([x, y], poly) {
  let inside = false;
  for (let i = 0, j = poly.length - 1; i < poly.length; j = i++) {
    const xi = poly[i][0], yi = poly[i][1];
    const xj = poly[j][0], yj = poly[j][1];
    if (((yi > y) !== (yj > y)) && (x < ((xj - xi) * (y - yi)) / (yj - yi) + xi)) inside = !inside;
  }
  return inside;
}

// Nearest point on segment a→b to p.
function nearestOnSeg(p, a, b) {
  const dx = b[0] - a[0], dy = b[1] - a[1];
  const len2 = dx * dx + dy * dy;
  if (len2 === 0) return [a[0], a[1]];
  let t = ((p[0] - a[0]) * dx + (p[1] - a[1]) * dy) / len2;
  t = Math.max(0, Math.min(1, t));
  return [a[0] + t * dx, a[1] + t * dy];
}

// Nearest point on a polygon's boundary, with its distance from p.
export function nearestOnPoly(p, poly) {
  let best = null, bestD = Infinity;
  for (let i = 0, j = poly.length - 1; i < poly.length; j = i++) {
    const q = nearestOnSeg(p, poly[j], poly[i]);
    const d = Math.hypot(q[0] - p[0], q[1] - p[1]);
    if (d < bestD) { bestD = d; best = q; }
  }
  return { point: best, dist: bestD };
}

// Do segments p1→p2 and p3→p4 properly intersect?
export function segmentsIntersect(p1, p2, p3, p4) {
  const d = (a, b, c) => (b[0] - a[0]) * (c[1] - a[1]) - (b[1] - a[1]) * (c[0] - a[0]);
  const d1 = d(p3, p4, p1), d2 = d(p3, p4, p2), d3 = d(p1, p2, p3), d4 = d(p1, p2, p4);
  return (((d1 > 0 && d2 < 0) || (d1 < 0 && d2 > 0)) &&
          ((d3 > 0 && d4 < 0) || (d3 < 0 && d4 > 0)));
}

// Does segment a→b cross a building polygon (cut an edge, or run through it)?
export function segmentCrossesPoly(a, b, poly) {
  for (let i = 0, j = poly.length - 1; i < poly.length; j = i++) {
    if (segmentsIntersect(a, b, poly[j], poly[i])) return true;
  }
  return pointInPoly([(a[0] + b[0]) / 2, (a[1] + b[1]) / 2], poly); // fully inside
}

// If pt sits inside any obstacle polygon, push it just outside the nearest
// edge (by `margin` px). Iterates a few times to escape packed blocks.
// Returns { point, moved }. Keeps a drawn path off buildings.
export function snapOutOfPolys(pt, polys, margin = 0) {
  let p = pt, moved = false;
  for (let iter = 0; iter < 4; iter++) {
    let hit = null;
    for (const poly of polys) {
      if (poly && poly.length >= 3 && pointInPoly(p, poly)) { hit = poly; break; }
    }
    if (!hit) break;
    const { point } = nearestOnPoly(p, hit);
    if (!point) break;
    let ux = point[0] - p[0], uy = point[1] - p[1];
    const len = Math.hypot(ux, uy) || 1;
    p = [point[0] + (ux / len) * margin, point[1] + (uy / len) * margin];
    moved = true;
  }
  return { point: p, moved };
}

export function utmDistance(a, b) {
  return Math.hypot(a.e - b.e, a.n - b.n);
}

// Bearing from -> to, degrees, 0 = North, clockwise.
export function headingDeg(from, to) {
  const dE = to.e - from.e, dN = to.n - from.n;
  return (Math.atan2(dE, dN) * 180 / Math.PI + 360) % 360;
}

// [minX, minY, maxX, maxY] around a list of points
export const boxOf = (points) => points.reduce(
  ([a, b, c, d], [x, y]) => [Math.min(a, x), Math.min(b, y), Math.max(c, x), Math.max(d, y)],
  [Infinity, Infinity, -Infinity, -Infinity]
);
