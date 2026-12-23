const { heroui } = require("@heroui/react");

/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./app/**/*.{js,jsx,ts,tsx}",
    "./components/**/*.{js,jsx,ts,tsx}",
    "./node_modules/@heroui/theme/dist/**/*.{js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        vbg: "#03070D",
        vsurf: "#070F1A",
        vsurf2: "#0B1825",
        vcyan: "#00C6DE",
        vborder: "rgba(0,198,222,0.14)",
        vtext: "#dde8f0",
        vsub: "rgba(255,255,255,0.5)",
      },
    },
  },
  // HeroUI provides the interactive components; DaisyUI provides utility
  // component classes. Both are Tailwind plugins and coexist.
  darkMode: "class",
  plugins: [
    heroui({
      themes: {
        dark: {
          colors: {
            background: "#03070D",
            primary: { DEFAULT: "#00C6DE", foreground: "#03070D" },
            focus: "#00C6DE",
          },
        },
      },
    }),
    require("daisyui"),
  ],
  daisyui: {
    themes: ["dark"],
    logs: false,
  },
};
