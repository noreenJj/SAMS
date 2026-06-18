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
    <div className="gold-pill min-w-[82px] py-3 px-2 text-center">
      <div className="text-3xl md:text-4xl font-bold leading-none tabular text-[#FFEE24]">
        {value}
      </div>
      <div className="text-[11px] uppercase tracking-widest text-white/55 mt-1">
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
    <main className="min-h-screen pb-10">
      {/* HERO */}
      <header className="text-center px-4 pt-12 pb-6">
        <div className="mx-auto max-w-4xl">
          <p className="text-sm md:text-base tracking-[0.18em] uppercase text-[#afa220] font-semibold">
            🇹🇿 Dar es Salaam International Trade Fair
          </p>
          <h1 className="text-4xl md:text-6xl font-bold my-3 leading-tight">
            <span className="gold-text">50<sup>th</sup> DITF</span>
            <span className="text-white"> · SabaSaba 2026</span>
          </h1>
          <h3 className="text-lg md:text-xl font-medium text-white/85">{t.title}</h3>
          <p className="text-sm md:text-base mt-1 text-white/45 max-w-2xl mx-auto">{t.meta}</p>

          <div className="flex justify-center gap-2.5 mt-7 flex-wrap">
            <MasterUnit value={master.d} label={t.days} />
            <MasterUnit value={master.h} label={t.hrs} />
            <MasterUnit value={master.m} label={t.min} />
            <MasterUnit value={master.s} label={t.sec} />
          </div>
          <p className="mt-4 text-white/70">{master.msg}</p>

          {/* HeroUI Buttons — gold language toggle */}
          <div className="flex justify-center gap-2 mt-6">
            <Button
              radius="full"
              size="sm"
              variant={lang === "en" ? "solid" : "bordered"}
              className={
                lang === "en"
                  ? "bg-[#FFEE24] text-black font-semibold"
                  : "text-[#FFEE24] border-[#afa220]"
              }
              onPress={() => setLang("en")}
            >
              English
            </Button>
            <Button
              radius="full"
              size="sm"
              variant={lang === "sw" ? "solid" : "bordered"}
              className={
                lang === "sw"
                  ? "bg-[#FFEE24] text-black font-semibold"
                  : "text-[#FFEE24] border-[#afa220]"
              }
              onPress={() => setLang("sw")}
            >
              Kiswahili
            </Button>
          </div>
        </div>
      </header>

      {/* TIMETABLE — gold-bordered dark card */}
      <section className="mx-auto max-w-5xl px-3 mt-4">
        <div className="gold-card overflow-hidden p-1.5">
          <div className="overflow-x-auto rounded-[22px]">
            <table className="table w-full">
              <thead>
                <tr className="text-[#FFEE24] text-xs uppercase tracking-wider border-b border-[#afa220]/30">
                  <th className="w-32 bg-transparent">{t.time}</th>
                  <th className="bg-transparent">{t.prog}</th>
                  <th className="hidden md:table-cell bg-transparent">{t.resp}</th>
                  <th className="w-36 bg-transparent">{t.cd}</th>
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
                        "border-b border-white/5 " +
                        (st.kind === "now"
                          ? "row-now"
                          : st.kind === "done"
                          ? "text-white/35"
                          : "text-white/85")
                      }
                    >
                      <td className="font-semibold align-top text-white">{d.t}</td>
                      <td className="align-top">{d.a}</td>
                      <td className="align-top hidden md:table-cell text-sm text-white/45">
                        {d.r}
                      </td>
                      <td className="align-top">
                        {st.kind === "upcoming" && (
                          <span className="tabular font-semibold text-[#FFEE24]/80 whitespace-nowrap">
                            {st.text}
                          </span>
                        )}
                        {st.kind === "now" && (
                          <Chip size="sm" className="bg-[#FFEE24] text-black font-semibold">
                            ● {t.now}
                          </Chip>
                        )}
                        {st.kind === "done" && (
                          <Chip size="sm" className="bg-white/10 text-white/45">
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
        </div>
        <p className="text-center text-xs text-white/35 py-5">
          Live countdowns based on your device&apos;s local time · Event time zone: EAT (UTC+3)
        </p>
      </section>

      <footer className="text-center py-6 px-4 text-[#afa220] text-sm">
        “Dar es Salaam International Trade Fair · SabaSaba · Pride of Tanzania”
      </footer>
    </main>
  );
}
