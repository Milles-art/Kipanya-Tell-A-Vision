import { Link } from "@tanstack/react-router";
import { ArrowRight, Play } from "lucide-react";
import FollowButton from "@/components/follow-button.tsx";
import { formatViews, shortEpisode, thumbnail, videosForTheme, type Theme } from "@/lib/catalog.ts";

type ThemeShelfProps = { theme: Theme; index: number };

/** A full-bleed colored band showing one theme and its latest three episodes. */
export default function ThemeShelf({ theme, index }: ThemeShelfProps) {
  const videos = videosForTheme(theme.slug);
  const latest = videos.slice(0, 3);
  const number = String(index + 1).padStart(2, "0");

  return (
    <section className="relative overflow-hidden" style={{ backgroundColor: theme.color, color: theme.ink }}>
      <span
        aria-hidden
        className="pointer-events-none absolute -right-6 -top-10 select-none font-display text-[16rem] leading-none opacity-10 sm:text-[22rem]"
      >
        {number}
      </span>
      <div className="relative mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1fr_2fr] lg:py-20">
        <div className="flex flex-col">
          <p className="font-mono text-xs font-bold uppercase tracking-[0.25em] opacity-80">
            {number} · {theme.swahili}
          </p>
          <h3 className="mt-3 font-display text-6xl uppercase leading-none sm:text-7xl">{theme.name}</h3>
          <p className="mt-4 max-w-sm text-base opacity-85">{theme.description}</p>
          <p className="mt-4 font-mono text-sm font-bold">
            {videos.length} {videos.length === 1 ? "episode" : "episodes"}
          </p>
          <div className="mt-6 flex flex-wrap items-center gap-3">
            <FollowButton theme={theme} />
            <Link
              to="/themes/$slug"
              params={{ slug: theme.slug }}
              className="inline-flex h-10 items-center gap-2 rounded-full px-5 text-sm font-bold shadow-[3px_3px_0_0_rgba(0,0,0,0.25)] transition-transform hover:-translate-y-0.5 cursor-pointer"
              style={{ backgroundColor: theme.ink, color: theme.color }}
            >
              See all {videos.length} <ArrowRight className="size-4" />
            </Link>
          </div>
        </div>
        <ul className="grid gap-5 sm:grid-cols-3">
          {latest.map((video) => (
            <li key={video.id}>
              <Link to="/watch/$id" params={{ id: video.id }} className="group block cursor-pointer">
                <div className="relative overflow-hidden rounded-md shadow-[6px_6px_0_0_rgba(0,0,0,0.25)]">
                  <img
                    src={thumbnail(video.id, "hq")}
                    alt={video.title}
                    loading="lazy"
                    className="aspect-video w-full object-cover transition-transform duration-500 group-hover:scale-105"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent to-60%" />
                  <span className="absolute bottom-2.5 left-2.5 grid size-10 place-items-center rounded-full bg-[#ef3a42] text-white shadow-[0_0_0_4px_rgba(239,58,66,0.3)] transition-transform group-hover:scale-110">
                    <Play className="size-4 translate-x-px fill-current" />
                  </span>
                  {video.episode && (
                    <span className="absolute right-2.5 top-2.5 rounded-sm bg-black/80 px-1.5 py-0.5 font-mono text-[10px] font-bold uppercase text-white">
                      {shortEpisode(video.episode)}
                    </span>
                  )}
                </div>
                <p className="mt-3 line-clamp-2 text-[17px] font-bold leading-snug underline-offset-4 group-hover:underline">{video.title}</p>
                <p className="mt-1 font-mono text-xs font-semibold opacity-90">
                  {video.episode ? `${video.episode} · ` : ""}
                  {formatViews(video.views)}
                </p>
              </Link>
            </li>
          ))}
        </ul>
      </div>
    </section>
  );
}
