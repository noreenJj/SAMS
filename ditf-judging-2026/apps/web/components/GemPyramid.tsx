import type { CSSProperties } from "react";

// A slowly spinning 3D gold pyramid — used as a "winner gem" prepended to 1st place.
// `size` is the rendered px dimension; all geometry scales off it.
export function GemPyramid({ size = 28, className }: { size?: number; className?: string }) {
  return (
    <div
      className={`pyramid-loader${className ? ` ${className}` : ""}`}
      style={{ "--pl-size": `${size}px` } as CSSProperties}
      aria-hidden="true"
    >
      <div className="wrapper">
        <span className="side side1" />
        <span className="side side2" />
        <span className="side side3" />
        <span className="side side4" />
        <span className="side side5" />
        <span className="side side6" />
        <span className="side side7" />
        <span className="side side8" />
        <span className="shadow" />
      </div>
    </div>
  );
}
