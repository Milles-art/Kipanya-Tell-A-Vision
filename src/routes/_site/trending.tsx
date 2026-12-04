import { Link, createFileRoute } from "@tanstack/react-router";
import { Eye, Play, TrendingUp } from "lucide-react";
import { z } from "zod";
import { Button } from "@/components/ui/button.tsx";
import {
  THEMES,
  formatDate,
  formatViews,
  getTheme,
  mostWatched,
  shortEpisode,
  themeOf,
  thumbnail,
  totalViews,
  type ThemeSlug,
  type Video,
} from "@/lib/catalog.ts";
import { cn } from "@/lib/utils.ts";

const themeSlugs = THEMES.map((t) => t.slug) as [ThemeSlug, ...ThemeSlug[]];

export const Route = createFileRoute("/_site/trending")({
  validateSearch: z.object({
    theme: z.enum(themeSlugs).optional().catch(undefined),
  }),
  head: () => ({
    meta: [
      { title: "Trending | Kipanya Tell A Vision" },
      {
        name: "description",
        content: "The most-watched Kipanya Tell A Vision episodes, ranked by views. Filter the chart by theme.",
      },
    ],
  }),
  component: TrendingPage,
});

const chipClass =
  "rounded-full border-2 px-4 py-1.5 text-sm font-semibold transition-colors cursor-pointer";

function TrendingPage() {
  const { theme: themeSlug } = Route.useSearch();
  const activeTheme = themeSlug ? getTheme(themeSlug) : undefined;
  const ranked = mostWatched(10, themeSlug);
  const [first, ...rest] = ranked;
  const allRanked = mostWatched(undefined, themeSlug);

  const stats = [
    { label: "Views on this chart", value: formatViews(totalViews(ranked)).replace(" views", "") },
    { label: "Episodes ranked", value: String(allRanked.length) },
    activeTheme || !first
      ? { label: "Most views", value: first ? formatViews(first.views).replace(" views", "") : "0" }
      : { label: "Top theme", value: themeOf(first).name },
  ];

  return (
    <div>
      <section className="border-b">
        <div className="mx-auto max-w-7xl px-4 pb-10 pt-14 sm:px-6">
          <p className="mb-3 inline-flex items-center gap-2 font-mono text-xs font-bold uppercase tracking-[0.25em] text-primary">
            <TrendingUp className="size-4" /> Chati ya Kipanya
          </p>
          <h1 className="font-display text-6xl uppercase leading-[0.88] text-balance sm:text-8xl">
            Trending <span className="text-primary">{activeTheme ? `in ${activeTheme.name}` : "now"}</span>
          </h1>
          <p className="mt-4 max-w-xl text-muted-foreground">
            The episodes people keep coming back to, ranked by YouTube views.
          </p>

          <dl className="mt-8 grid max-w-2xl grid-cols-3 gap-4">
            {stats.map((s) => (
              <div key={s.label} className="border-l-4 border-primary pl-3">
                <dt className="font-mono text-[11px] uppercase tracking-wider text-muted-foreground">{s.label}</dt>
                <dd className="font-display text-3xl uppercase sm:text-4xl">{s.value}</dd>
              </div>
            ))}
          </dl>

          <nav className="mt-10 flex flex-wrap gap-2" aria-label="Filter by theme">
            <Link
              to={Route.fullPath}
              search={{}}
              className={cn(chipClass, !themeSlug ? "border-foreground bg-foreground text-background" : "border-border hover:border-foreground")}
            >
              All themes
            </Link>
            {THEMES.map((t) => (
              <Link
                key={t.slug}
                to={Route.fullPath}
                search={{ theme: t.slug }}
                className={cn(chipClass, themeSlug === t.slug ? "border-foreground bg-foreground text-background" : "border-border hover:border-foreground")}
              >
                {t.name}
              </Link>
            ))}
          </nav>
        </div>
      </section>

      <div className="mx-auto max-w-7xl px-4 py-12 sm:px-6">
        {first ? (
          <>
            <FeaturedNumberOne video={first} />
            {rest.length > 0 && (
              <ol className="mt-10 divide-y border-y">
                {rest.map((video, i) => {
                  const theme = themeOf(video);
                  const episode = shortEpisode(video.episode);
                  return (
                    <li key={video.id}>
                      <Link
                        to="/watch/$id"
                        params={{ id: video.id }}
                        className="group flex items-center gap-4 py-4 transition-colors hover:bg-muted/60 sm:gap-6 sm:px-3 cursor-pointer"
                      >
                        <span className="w-12 shrink-0 text-center font-display text-4xl text-muted-foreground group-hover:text-primary sm:w-16 sm:text-5xl">
                          {i + 2}
                        </span>
                        <img
                          src={thumbnail(video.id, "hq")}
                          alt=""
                          loading="lazy"
                          className="aspect-video w-28 shrink-0 rounded-md object-cover sm:w-44"
                        />
                        <div className="min-w-0 flex-1">
                          <p className="mb-1 inline-flex items-center gap-1.5 font-mono text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                            <span className="size-2 rounded-full border border-foreground/20" style={{ backgroundColor: theme.color }} />
                            {theme.name}
                            {episode ? ` · ${episode}` : ""}
                          </p>
                          <p className="line-clamp-2 font-semibold leading-snug group-hover:text-primary sm:text-lg">
                            {video.title}
                          </p>
                          <p className="mt-1 text-xs text-muted-foreground">{formatDate(video.publishedAt)}</p>
                        </div>
                        <span className="hidden items-center gap-1.5 font-mono text-sm font-bold sm:inline-flex">
                          <Eye className="size-4 text-muted-foreground" /> {formatViews(video.views).replace(" views", "")}
                        </span>
                      </Link>
                    </li>
                  );
                })}
              </ol>
            )}
          </>
        ) : (
          <p className="py-20 text-center text-muted-foreground">No ranked episodes in this theme yet.</p>
        )}
      </div>
    </div>
  );
}

function FeaturedNumberOne({ video }: { video: Video }) {
  const theme = themeOf(video);

  return (
    <Link
      to="/watch/$id"
      params={{ id: video.id }}
      className="group grid overflow-hidden rounded-2xl border-4 border-foreground bg-card shadow-[10px_10px_0_0_var(--color-primary)] md:grid-cols-[1.3fr_1fr] cursor-pointer"
    >
      <div className="relative aspect-video overflow-hidden md:aspect-auto">
        <img
          src={thumbnail(video.id)}
          alt={video.title}
          className="size-full object-cover transition-transform duration-700 group-hover:scale-105"
        />
        <span className="absolute left-4 top-2 font-display text-[7rem] leading-none text-white drop-shadow-[0_4px_0_#e3262f] sm:text-[9rem]">
          1
        </span>
      </div>
      <div className="flex flex-col justify-center gap-4 p-6 sm:p-10">
        <span
          className="w-fit rounded-sm px-2 py-0.5 font-mono text-xs font-bold uppercase"
          style={{ backgroundColor: theme.color, color: theme.ink }}
        >
          {theme.name}
          {video.episode ? ` · ${video.episode}` : ""}
        </span>
        <h2 className="font-display text-4xl uppercase leading-tight text-balance sm:text-5xl">{video.title}</h2>
        <p className="font-mono text-sm text-muted-foreground">
          {formatViews(video.views)} · {formatDate(video.publishedAt)}
        </p>
        <Button size="lg" className="pointer-events-none mt-2 h-12 w-fit px-6 text-base font-bold" tabIndex={-1}>
          <Play className="fill-current" /> Watch number one
        </Button>
      </div>
    </Link>
  );
}
