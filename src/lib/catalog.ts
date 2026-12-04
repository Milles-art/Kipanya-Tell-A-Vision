export type ThemeSlug =
  | "kalamu"
  | "asilimia-10"
  | "watafutaji"
  | "kaypee-joint"
  | "matukio"
  | "fikra";

export type Theme = {
  slug: ThemeSlug;
  name: string;
  swahili: string;
  description: string;
  /** Panel background color for this theme. */
  color: string;
  /** Readable text color on top of `color`. */
  ink: string;
  commentsEnabled: boolean;
};

export type Video = {
  id: string;
  title: string;
  theme: ThemeSlug;
  publishedAt: string;
  views: number;
  episode?: string;
  premiere?: boolean;
  commentsEnabled?: boolean;
};

export const CHANNEL = {
  name: "Kipanya Tell A Vision",
  handle: "@kipanyatellavision2",
  url: "https://www.youtube.com/@kipanyatellavision2",
  subscribeUrl:
    "https://www.youtube.com/@kipanyatellavision2?sub_confirmation=1",
  avatar:
    "https://yt3.googleusercontent.com/Y2tze3kq7JK-GnTurfibM3izpg34B_OY0T30QjLzJPRMmsCVPnZaqdo6stUN8-xOU10P8CAp=s160-c-k-c0x00ffffff-no-rj",
  subscribers: "16K",
  videoCount: "492",
} as const;

export const THEMES: Theme[] = [
  {
    slug: "kalamu",
    name: "Kalamu",
    swahili: "Kalamu ya Kipanya",
    description:
      "Masoud Kipanya's pen on everyday Tanzania: politics, family, money and the things nobody says out loud.",
    color: "#e3262f",
    ink: "#ffffff",
    commentsEnabled: true,
  },
  {
    slug: "asilimia-10",
    name: "10%",
    swahili: "Asilimia Kumi",
    description:
      "Inside Temeke's community groups and how the 10% loans are changing small businesses, one kikundi at a time.",
    color: "#059669",
    ink: "#0b1a12",
    commentsEnabled: true,
  },
  {
    slug: "watafutaji",
    name: "Watafutaji",
    swahili: "Watafutaji",
    description:
      "The hustlers. A documentary series with Trias East Africa about people building something from nothing.",
    color: "#0a3d27",
    ink: "#f5f3ea",
    commentsEnabled: true,
  },
  {
    slug: "kaypee-joint",
    name: "KayPee Joint",
    swahili: "Gari la Umeme",
    description:
      "Behind the scenes at KayPee Motors: designing and building electric cars from scratch in Dar es Salaam.",
    color: "#111611",
    ink: "#f5f3ea",
    commentsEnabled: true,
  },
  {
    slug: "matukio",
    name: "Matukio & Ugeni",
    swahili: "Safari na Wageni",
    description:
      "Trips abroad, innovation weeks and visitors from Kenya, KMTC and beyond.",
    color: "#f5f3ea",
    ink: "#111611",
    commentsEnabled: false,
  },
  {
    slug: "fikra",
    name: "Fikra",
    swahili: "Fikra Fupi",
    description:
      "Short thoughts and hard questions. Quick to watch, long to think about.",
    color: "#f2b632",
    ink: "#111611",
    commentsEnabled: true,
  },
];

// Newest first.
export const VIDEOS: Video[] = [
  { id: "1NHcxgxke6o", title: "Lekipya: Kikundi cha Wasioona", theme: "asilimia-10", publishedAt: "2026-11-22T05:00:00Z", views: 0, premiere: true, commentsEnabled: false },
  { id: "M0DWANNmpPo", title: "Temeke: Kikundi cha Wama", theme: "asilimia-10", publishedAt: "2026-11-14T15:00:00Z", views: 278, episode: "Episode 3" },
  { id: "sllFxkfSMck", title: "Ndoto!", theme: "kalamu", publishedAt: "2026-11-08T15:00:00Z", views: 6900, episode: "Episode 48" },
  { id: "otwlU_MlLIA", title: "Saidi Washoto… Mpambe!", theme: "kalamu", publishedAt: "2026-11-06T15:00:00Z", views: 5200, episode: "Episode 47" },
  { id: "zEe61S_7aoc", title: "Mtu Unayemheshimu…!", theme: "kalamu", publishedAt: "2026-10-25T15:00:00Z", views: 7900, episode: "Episode 46" },
  { id: "B6wx_qD_f4A", title: "Huu ni Utumwa wa Kiakili", theme: "kalamu", publishedAt: "2026-10-18T15:00:00Z", views: 11000, episode: "Episode 45" },
  { id: "xZ5cyddXbK8", title: "Usijipe Umuhimu", theme: "kalamu", publishedAt: "2026-10-15T15:00:00Z", views: 8800, episode: "Episode 44" },
  { id: "zjfUdJ5WFVA", title: "Watafutaji", theme: "watafutaji", publishedAt: "2026-10-12T15:00:00Z", views: 8100, episode: "Episode 2" },
  { id: "hWbuZvZckKs", title: "Usisogee Kwenye Huo Mstari…", theme: "fikra", publishedAt: "2026-10-10T15:00:00Z", views: 372 },
  { id: "pWwombVBEkE", title: "Ungemwambia Nini?", theme: "fikra", publishedAt: "2026-10-09T15:00:00Z", views: 328 },
  { id: "NdqI7SkCuMo", title: "Tunavundika Ndizi", theme: "asilimia-10", publishedAt: "2026-10-07T15:00:00Z", views: 1500, episode: "Episode 3" },
  { id: "lFKw7vvHMWA", title: "Watafutaji", theme: "watafutaji", publishedAt: "2026-10-04T15:00:00Z", views: 4500, episode: "Episode 1" },
  { id: "_Pr6aXWum70", title: "Mheshimiwa Deo Ndejembi", theme: "kalamu", publishedAt: "2026-10-02T15:00:00Z", views: 13000, episode: "Episode 43" },
  { id: "SSKLtwY6kcU", title: "Ugeni Kutoka KMTC", theme: "matukio", publishedAt: "2026-09-30T15:00:00Z", views: 784 },
  { id: "wN1FMZsFe5I", title: "Temeke: Kikundi cha Fevmaz (Part 2)", theme: "asilimia-10", publishedAt: "2026-09-24T15:00:00Z", views: 712, episode: "Episode 2" },
  { id: "6YmsotTfE1c", title: "Nimerekebisha Ndoa", theme: "kalamu", publishedAt: "2026-09-22T15:00:00Z", views: 9500, episode: "Episode 42" },
  { id: "GgKRhgKJMoI", title: "KayPee Joint", theme: "kaypee-joint", publishedAt: "2026-09-20T15:00:00Z", views: 1000 },
  { id: "8ii2THzRJnc", title: "Temeke: Kikundi cha Fevmaz", theme: "asilimia-10", publishedAt: "2026-09-18T15:00:00Z", views: 1200, episode: "Episode 2" },
  { id: "PUBUOFcW-Cw", title: "Muda na Baba", theme: "kalamu", publishedAt: "2026-09-15T15:00:00Z", views: 9800, episode: "Episode 41" },
  { id: "tGHrQ2cao2w", title: "KayPee Joint 2", theme: "kaypee-joint", publishedAt: "2026-09-13T15:00:00Z", views: 2300 },
  { id: "-sovH63ajGs", title: "Temeke: Kikundi cha Imalilo", theme: "asilimia-10", publishedAt: "2026-09-10T15:00:00Z", views: 2000, episode: "Episode 1" },
  { id: "-REMYVj1liA", title: "Watumishi wa Umma", theme: "kalamu", publishedAt: "2026-09-08T15:00:00Z", views: 14000, episode: "Episode 40" },
  { id: "EgChT6-P0_g", title: "Innovation Week", theme: "matukio", publishedAt: "2026-09-05T15:00:00Z", views: 1400 },
  { id: "eB-dZ-KXM8I", title: "Upatu", theme: "kalamu", publishedAt: "2026-09-03T15:00:00Z", views: 12000, episode: "Episode 39" },
  { id: "W2qgP5xkt1s", title: "Spain: Day 1", theme: "matukio", publishedAt: "2026-09-01T15:00:00Z", views: 3300 },
  { id: "4ZvX8YoWAkE", title: "Mabasi ya Njano vs Saint Kayumba?", theme: "kalamu", publishedAt: "2026-08-25T15:00:00Z", views: 7600, episode: "Episode 38" },
  { id: "oYm96BE_7l0", title: "Tumepata Ugeni Kutoka Kenya", theme: "matukio", publishedAt: "2026-08-22T15:00:00Z", views: 3000 },
  { id: "-DZaCX72vO0", title: "KayPee Joints", theme: "kaypee-joint", publishedAt: "2026-08-20T15:00:00Z", views: 1600 },
  { id: "1r-OYgg5d-4", title: "Dira ya 2050", theme: "kalamu", publishedAt: "2026-08-18T15:00:00Z", views: 11000, episode: "Episode 38" },
  { id: "pi_EDOLq6uk", title: "Kwanini Hamna Mahaba na Kazi Yenu?", theme: "fikra", publishedAt: "2026-08-15T15:00:00Z", views: 6100 },
];

/** Fixed reference point so "new" badges render the same on server and client. */
const NEWEST_UPLOAD = Date.parse(VIDEOS[0].publishedAt);
const NEW_WINDOW_MS = 21 * 24 * 60 * 60 * 1000;

const MONTHS = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

export function getTheme(slug: string): Theme | undefined {
  return THEMES.find((t) => t.slug === slug);
}

export function getVideo(id: string): Video | undefined {
  return VIDEOS.find((v) => v.id === id);
}

export function videosForTheme(slug: ThemeSlug): Video[] {
  return VIDEOS.filter((v) => v.theme === slug);
}

export function themeOf(video: Video): Theme {
  const theme = getTheme(video.theme);
  if (!theme) throw new Error(`Unknown theme ${video.theme}`);
  return theme;
}

export function commentsEnabled(video: Video): boolean {
  return video.commentsEnabled ?? themeOf(video).commentsEnabled;
}

export function isNew(video: Video): boolean {
  return NEWEST_UPLOAD - Date.parse(video.publishedAt) < NEW_WINDOW_MS;
}

export function newUploads(): Video[] {
  return VIDEOS.filter(isNew);
}

/** Videos ranked by view count, optionally within one theme. */
export function mostWatched(limit = VIDEOS.length, theme?: ThemeSlug): Video[] {
  return VIDEOS.filter((v) => v.views > 0 && (!theme || v.theme === theme))
    .sort((a, b) => b.views - a.views)
    .slice(0, limit);
}

export function totalViews(videos: Video[]): number {
  return videos.reduce((sum, v) => sum + v.views, 0);
}

export function formatViews(views: number): string {
  if (views === 0) return "Premiere";
  if (views >= 1000) {
    const value = (views / 1000).toFixed(views >= 10000 ? 0 : 1).replace(/\.0$/, "");
    return `${value}K views`;
  }
  return `${views} views`;
}

/** UTC-based so server and browser always print the same date. */
export function formatDate(iso: string): string {
  const d = new Date(iso);
  return `${MONTHS[d.getUTCMonth()]} ${d.getUTCDate()}, ${d.getUTCFullYear()}`;
}

export function shortEpisode(episode?: string): string | null {
  return episode ? episode.replace("Episode ", "EP ") : null;
}

export function thumbnail(id: string, quality: "max" | "hq" = "max"): string {
  return `https://i.ytimg.com/vi/${id}/${quality === "max" ? "maxresdefault" : "hqdefault"}.jpg`;
}

export function searchVideos(query: string): Video[] {
  const q = query.trim().toLowerCase();
  if (!q) return [];
  return VIDEOS.filter((v) => {
    const theme = themeOf(v);
    return [v.title, theme.name, theme.swahili, v.episode ?? ""]
      .join(" ")
      .toLowerCase()
      .includes(q);
  });
}
