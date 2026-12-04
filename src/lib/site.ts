import type { RoutePath } from "@/router.tsx";

type Site = {
  name: string;
  tagline: string;
  description: string;
  nav: Array<{ label: string; to: RoutePath }>;
};

export const site: Site = {
  name: "Kipanya Tell A Vision",
  tagline: "Watch, organized by theme",
  description:
    "Watch Kipanya Tell A Vision: Kalamu, 10%, Watafutaji, KayPee Joint and more. Organized by theme, straight from YouTube.",
  nav: [
    { label: "Home", to: "/" },
    { label: "Themes", to: "/themes" },
    { label: "Library", to: "/library" },
    { label: "Trending", to: "/trending" },
    { label: "About", to: "/about" },
  ],
};
