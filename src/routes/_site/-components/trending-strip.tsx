import { Link } from "@tanstack/react-router";
import { ArrowRight, TrendingUp } from "lucide-react";
import { Button } from "@/components/ui/button.tsx";
import { formatViews, mostWatched, themeOf, thumbnail } from "@/lib/catalog.ts";

export default function TrendingStrip() {
  const top = mostWatched(5);

  return (
    <section className="bg-background">
      <div className="mx-auto max-w-7xl px-4 py-20 sm:px-6">
        <div className="overflow-hidden rounded-2xl border-4 border-foreground bg-[#111611] p-8 text-[#f5f3ea] shadow-[12px_12px_0_0_var(--color-accent)] sm:p-12">
          <div className="flex flex-wrap items-end justify-between gap-6">
            <div>
              <p className="mb-3 inline-flex items-center gap-2 font-mono text-xs font-bold uppercase tracking-[0.25em] text-[#f2b632]">
                <TrendingUp className="size-4" /> Most watched
              </p>
              <h2 className="font-display text-5xl uppercase leading-[0.9] sm:text-6xl">
                What Tanzania <span className="text-[#ef3a42]">is watching.</span>
              </h2>
            </div>
            <Button
              render={<Link to="/trending" />}
              nativeButton={false}
              size="lg"
              className="h-12 px-6 text-base font-bold"
            >
              Full chart <ArrowRight />
            </Button>
          </div>

          <ol className="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            {top.map((video, i) => {
              const theme = themeOf(video);
              return (
                <li key={video.id}>
                  <Link to="/watch/$id" params={{ id: video.id }} className="group block cursor-pointer">
                    <div className="relative aspect-video overflow-hidden rounded-md">
                      <img
                        src={thumbnail(video.id, "hq")}
                        alt={video.title}
                        loading="lazy"
                        className="size-full object-cover transition-transform duration-500 group-hover:scale-105"
                      />
                      <span className="absolute -bottom-2 left-2 font-display text-6xl leading-none text-white drop-shadow-[0_2px_0_#e3262f]">
                        {i + 1}
                      </span>
                    </div>
                    <p className="mt-3 font-mono text-[11px] font-semibold uppercase tracking-wider text-white/60">
                      {theme.name} · {formatViews(video.views)}
                    </p>
                    <p className="mt-1 line-clamp-2 font-semibold leading-snug group-hover:text-[#f2b632]">
                      {video.title}
                    </p>
                  </Link>
                </li>
              );
            })}
          </ol>
        </div>
      </div>
    </section>
  );
}
