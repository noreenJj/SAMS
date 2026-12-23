/** @type {import('next').NextConfig} */
// Static export served by SAMS from public/ground-map, so no Node process is
// needed on the server. SAMS (Laravel) answers all data calls.
export default {
  output: "export",
  basePath: "/ground-map",
  reactStrictMode: true,
  eslint: { ignoreDuringBuilds: true },
};
