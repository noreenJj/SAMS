"use client";

import { useEffect, useState } from "react";
import { BASE_PATH } from "./base";

// The road drawing under the buildings, and the size of the map's coordinates.
export function useRoads() {
  const [roads, setRoads] = useState("");
  const [dims, setDims] = useState({ w: 4902, h: 4641 });
  useEffect(() => {
    fetch(`${BASE_PATH}/roads.svg`).then((r) => r.text()).then((txt) => {
      const m = txt.match(/viewBox="([\d.\s-]+)"/);
      const n = m ? m[1].trim().split(/\s+/).map(Number) : [];
      if (n.length === 4) setDims({ w: n[2], h: n[3] });
      setRoads(txt.replace(/^[\s\S]*?<svg[^>]*>/, "").replace(/<\/svg>\s*$/, ""));
    }).catch(() => {});
  }, []);
  return { roads, dims };
}
