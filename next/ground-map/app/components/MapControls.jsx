"use client";

function MapButton({ title, active, onClick, children }) {
  return (
    <button onClick={onClick} title={title} aria-label={title} aria-pressed={active}
      className={`w-11 h-11 grid place-items-center text-lg font-semibold ${active ? "bg-vcyan text-vbg" : "text-white/85 hover:bg-white/10"}`}>
      {children}
    </button>
  );
}

export default function MapControls({ onZoom, onShowAll, threeD, onThreeD }) {
  return (
    <div className="flex flex-col overflow-hidden rounded-xl border border-white/10 bg-vsurf/95 shadow-lg divide-y divide-white/10">
      <MapButton title="Zoom in" onClick={() => onZoom({ factor: 1.6 })}>+</MapButton>
      <MapButton title="Zoom out" onClick={() => onZoom({ factor: 1 / 1.6 })}>−</MapButton>
      <MapButton title="Show the whole ground" onClick={onShowAll}>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" /></svg>
      </MapButton>
      <MapButton title="3D buildings" active={threeD} onClick={onThreeD}><span className="text-xs">3D</span></MapButton>
    </div>
  );
}
