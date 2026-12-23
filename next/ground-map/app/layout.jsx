import "./globals.css";
import { Inter } from "next/font/google";
import { Providers } from "./providers";

// Geist isn't in this Next version's font list; Inter gives the same clean,
// modern feel. Exposed as --font-geist-sans so globals.css is unchanged.
const geist = Inter({ subsets: ["latin"], variable: "--font-geist-sans" });

export const metadata = {
  title: "Sabasaba ground map",
  description: "Find halls, pavilions and services at the Mwl. J.K. Nyerere Trade Fair Ground.",
};

export default function RootLayout({ children }) {
  return (
    <html lang="en" className={`dark ${geist.variable}`}>
      <body className="antialiased">
        <Providers>{children}</Providers>
      </body>
    </html>
  );
}
