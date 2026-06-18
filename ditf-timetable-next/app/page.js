"use client";

import { useEffect, useState } from "react";
import { Button } from "@heroui/button";
import { Chip } from "@heroui/chip";
import { EVENT_DATE, events, T } from "./data";

const pad = (n) => String(n).padStart(2, "0");
const startDate = () => new Date(`${EVENT_DATE}T09:00:00+03:00`);
const evStart = (i) => new Date(`${EVENT_DATE}T${events[i].start}:00+03:00`);

function MasterUnit({ value, label }) {
  return (
    <div className="min-w-[78px] rounded-xl bg-white/15 border border-white/20 py-3 px-2 text-center backdrop-blur-sm">
      <div className="text-3xl md:text-4xl font-bold leading-none tabular text-white">
        {value}
      </div>
      <div className="text-[11px] uppercase tracking-widest text-white/80 mt-1">
        {label}
      </div>
    </div>
  );
}

export default function Page() {
  const [lang, setLang] = useState("en");
  const [now, setNow] = useState(() => new Date());

  useEffect(() => {
    const id = setInterval(() => setNow(new Date()), 1000);
    return () => clearInterval(id);
  }, []);

  const t = T[lang];
  const start = startDate();
  const last = evStart(events.length - 1);
  const diff = start - now;

  let master;
  if (diff > 0) {
    master = {
      d: Math.floor(diff / 86400000),
      h: pad(Math.floor((diff % 86400000) / 3600000)),
      m: pad(Math.floor((diff % 3600000) / 60000)),
      s: pad(Math.floor((diff % 60000) / 1000)),
      msg: t.before,
    };
  } else if (now <= last) {
    master = { d: "—", h: "—", m: "—", s: "—", msg: `🔴 ${t.live}` };
  } else {
    master = { d: "✓", h: "✓", m: "✓", s: "✓", msg: t.done };
  }

  function rowState(i) {
    const s = evStart(i);
    const next =
      i < events.length - 1 ? evStart(i + 1) : new Date(s.getTime() + 15 * 60000);
    const d = s - now;
    if (d > 0) {
      const dd = Math.floor(d / 86400000);
      const hh = pad(Math.floor((d % 86400000) / 3600000));
      const mm = pad(Math.floor((d % 3600000) / 60000));
      const ss = pad(Math.floor((d % 60000) / 1000));
      return { kind: "upcoming", text: dd > 0 ? `${dd}d ${hh}:${mm}:${ss}` : `${hh}:${mm}:${ss}` };
    }
    if (now < next) return { kind: "now" };
    return { kind: "done" };
  }

  return (
    <main className="min-h-screen">
      {/* HERO */}
      <header className="hero-grad text-white text-center px-4 py-10">
        <div className="mx-auto max-w-4xl">
          <p className="text-lg opacity-90">🇹🇿 Dar es Salaam International Trade Fair</p>
          <h1 className="text-4xl md:text-6xl font-bold my-2">
            50<sup>th</sup> DITF · SabaSaba 2026
          </h1>
          <h3 className="text-xl font-normal">{t.title}</h3>
          <p className="text-lg mt-1">{t.meta}</p>

          <div className="flex justify-center gap-2 mt-6 flex-wrap">
            <MasterUnit value={master.d} label={t.days} />
            <MasterUnit value={master.h} label={t.hrs} />
            <MasterUnit value={master.m} label={t.min} />
            <MasterUnit value={master.s} label={t.sec} />
          </div>
          <p className="mt-3 text-white/90">{master.msg}</p>

          {/* HeroUI Buttons for language toggle */}
          <div className="flex justify-center gap-2 mt-6">
            <Button
              radius="full"
              variant={lang === "en" ? "solid" : "bordered"}
              className={lang === "en" ? "bg-white text-ditf-green font-semibold" : "text-white border-white"}
              onPress={() => setLang("en")}
            >
              English
            </Button>
            <Button
              radius="full"
              variant={lang === "sw" ? "solid" : "bordered"}
              className={lang === "sw" ? "bg-white text-ditf-green font-semibold" : "text-white border-white"}
              onPress={() => setLang("sw")}
            >
              Kiswahili
            </Button>
          </div>
        </div>
      </header>

      {/* TIMETABLE (daisyUI table) */}
      <section className="mx-auto max-w-5xl px-3 py-8">
        <div className="overflow-x-auto rounded-2xl shadow-lg bg-white">
          <table className="table">
            <thead>
              <tr className="bg-ditf-green text-white text-sm">
                <th className="w-32">{t.time}</th>
                <th>{t.prog}</th>
                <th className="hidden md:table-cell">{t.resp}</th>
                <th className="w-36">{t.cd}</th>
              </tr>
            </thead>
            <tbody>
              {events.map((ev, i) => {
                const d = ev[lang];
                const st = rowState(i);
                return (
                  <tr
                    key={i}
                    className={
                      st.kind === "now"
                        ? "bg-emerald-50 border-l-4 border-ditf-green"
                        : st.kind === "done"
                        ? "text-gray-400"
                        : ""
                    }
                  >
                    <td className="font-semibold align-top">{d.t}</td>
                    <td className="align-top">{d.a}</td>
                    <td className="align-top hidden md:table-cell text-sm text-gray-600">
                      {d.r}
                    </td>
                    <td className="align-top">
                      {st.kind === "upcoming" && (
                        <span className="tabular font-semibold text-gray-500 whitespace-nowrap">
                          {st.text}
                        </span>
                      )}
                      {st.kind === "now" && (
                        <Chip color="success" variant="solid" size="sm">
                          ● {t.now}
                        </Chip>
                      )}
                      {st.kind === "done" && (
                        <Chip color="default" variant="flat" size="sm">
                          {t.ended}
                        </Chip>
                      )}
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>
        <p className="text-center text-xs text-gray-500 py-4">
          Live countdowns based on your device&apos;s local time · Event time zone: EAT (UTC+3)
        </p>
      </section>

      <footer className="hero-grad text-white text-center py-4 px-4">
        <p>“Dar es Salaam International Trade Fair · SabaSaba · Pride of Tanzania”</p>
      </footer>
    </main>
  );
}
