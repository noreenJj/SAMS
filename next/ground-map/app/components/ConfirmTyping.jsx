"use client";

import { useEffect, useRef, useState } from "react";

// GitHub-style confirmation: the button works only after the phrase is typed.
export default function ConfirmTyping({ title, children, phrase, action, danger = false, onConfirm, onClose }) {
  const [text, setText] = useState("");
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState("");
  const input = useRef(null);
  useEffect(() => { input.current?.focus(); }, []);
  const ok = text.trim() === phrase;

  async function submit(e) {
    e.preventDefault();
    if (!ok || busy) return;
    setBusy(true); setError("");
    try { await onConfirm(text.trim()); }
    catch (err) { setError(err.message); setBusy(false); }
  }

  return (
    <div className="fixed inset-0 z-[100] grid place-items-center bg-black/65 p-4"
      onKeyDown={(e) => { e.stopPropagation(); if (e.key === "Escape" && !busy) onClose(); }}>
      <form onSubmit={submit} role="dialog" aria-modal="true" aria-label={title}
        className="w-full max-w-md rounded-2xl border border-white/10 bg-vsurf p-5 shadow-2xl flex flex-col gap-4">
        <h2 className="text-lg font-semibold text-white">{title}</h2>
        <div className="text-sm leading-relaxed text-white/75 flex flex-col gap-2">{children}</div>
        <label className="text-sm text-white/75">
          To confirm, type <b className="font-mono text-white select-none">{phrase}</b>
          <input ref={input} value={text} onChange={(e) => setText(e.target.value)} onPaste={(e) => e.preventDefault()}
            autoComplete="off" autoCapitalize="off" spellCheck={false}
            className={`mt-2 w-full rounded-lg border bg-black/30 px-3 py-2.5 text-base text-white focus:outline-none ${ok ? "border-emerald-400" : "border-white/20 focus:border-vcyan"}`} />
        </label>
        {error && <p role="alert" className="text-sm text-red-400">{error}</p>}
        <div className="flex gap-2 justify-end">
          <button type="button" onClick={onClose} disabled={busy} className="rounded-lg px-4 py-2.5 text-sm text-white/80 hover:bg-white/10">Cancel</button>
          <button type="submit" disabled={!ok || busy}
            className={`rounded-lg px-4 py-2.5 text-sm font-semibold disabled:opacity-35 ${danger ? "bg-red-600 text-white" : "bg-vcyan text-vbg"}`}>
            {busy ? "Please wait…" : action}
          </button>
        </div>
      </form>
    </div>
  );
}
