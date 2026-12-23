// All data goes through SAMS (/ground-map-api). For edits SAMS checks the role
// and the unlock, then passes the call on to varlecon.com with the secret key.
const API = "/ground-map-api";
let csrf = "";

export async function api(path, opts = {}) {
  const r = await fetch(`${API}/${path}`, {
    credentials: "same-origin",
    ...opts,
    headers: { Accept: "application/json", "X-CSRF-TOKEN": csrf, ...(opts.headers || {}) },
  });
  const text = await r.text();
  let json = null;
  try { json = text ? JSON.parse(text) : null; } catch { /* non-JSON */ }
  if (!r.ok) {
    // 423 = the edit time ran out, 401/419 = the SAMS login ended
    if ([401, 419, 423].includes(r.status)) window.dispatchEvent(new Event("ground-map-locked"));
    throw new Error((json && (json.error || json.message)) || `HTTP ${r.status}`);
  }
  return json;
}
const send = (method) => (path, body) =>
  api(path, { method, headers: { "Content-Type": "application/json" }, body: JSON.stringify(body || {}) });

export async function loadMap() {
  const d = await api("map");
  csrf = d.csrf || "";
  return d;
}
export const unlock = (phrase) => send("POST")("unlock", { phrase });
export const lock = () => send("POST")("lock");

// The editor's calls, same names as in the original varlecon admin.
export const getJSON = (path) => api(`admin/${path}`);
export const postJSON = (path, body) => send("POST")(`admin/${path}`, body);
export const putJSON = (path, body) => send("PUT")(`admin/${path}`, body);
export const del = (path) => api(`admin/${path}`, { method: "DELETE" });
