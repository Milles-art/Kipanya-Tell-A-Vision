import { Link } from "@tanstack/react-router";
import { motion } from "motion/react";
import { ArrowRight, Play } from "lucide-react";
import { Button } from "@/components/ui/button.tsx";
import { CHANNEL, THEMES, VIDEOS, themeOf, thumbnail, videosForTheme } from "@/lib/catalog.ts";

const featured = VIDEOS[0];
const stack = VIDEOS.slice(1, 4);
const EASE = [0.22, 1, 0.36, 1] as const;

export default function Hero() {
  const featuredTheme = themeOf(featured);

  return (
    <section className="relative overflow-hidden border-b bg-background">
      {/* Diagonal theme-color stripes give the hero its poster feel */}
      <div className="pointer-events-none absolute -right-40 top-0 hidden h-full w-[55%] skew-x-[-12deg] lg:flex">
        {THEMES.slice(0, 4).map((t) => (
          <span key={t.slug} className="h-full flex-1 opacity-[0.07] dark:opacity-[0.12]" style={{ backgroundColor: t.color }} />
        ))}
      </div>
      <div className="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_1px_1px,var(--color-foreground)_1px,transparent_0)] bg-[size:22px_22px] opacity-[0.06]" />

      <div className="relative mx-auto grid max-w-7xl gap-12 px-4 py-14 sm:px-6 lg:grid-cols-[1.1fr_1fr] lg:py-24">
        <div className="flex flex-col justify-center">
          <div className="mb-6 inline-flex w-fit items-center gap-2 rounded-full border bg-card px-3 py-1.5 font-mono text-xs font-bold uppercase tracking-wider">
            <span className="relative flex size-2">
              <span className="absolute inline-flex size-full animate-ping rounded-full bg-primary opacity-75" />
              <span className="relative inline-flex size-2 rounded-full bg-primary" />
            </span>
            Premiere today · {featuredTheme.name}
          </div>

          <h1 className="font-display text-[3.25rem] uppercase leading-[0.88] tracking-wide text-balance sm:text-7xl xl:text-8xl">
            Watch the story.
            <br />
            <span className="text-primary">Join the</span>{" "}
            <span className="relative inline-block">
              conversation.
              <motion.span
                initial={{ scaleX: 0 }}
                animate={{ scaleX: 1 }}
                transition={{ duration: 0.8, delay: 0.4, ease: EASE }}
                className="absolute -bottom-1 left-0 h-3 w-full origin-left bg-accent -z-10"
              />
            </span>
          </h1>

          <p className="mt-6 max-w-lg text-lg text-muted-foreground">
            Every episode from <strong className="text-foreground">Kipanya Tell A Vision</strong>, sorted by
            theme and played right here. Follow the stories you love and join the conversation.
          </p>

          <div className="mt-8 flex flex-wrap gap-3">
            <Button
              render={<Link to="/watch/$id" params={{ id: featured.id }} />}
              nativeButton={false}
              size="lg"
              className="h-12 px-6 text-base font-bold"
            >
              <Play className="fill-current" /> Watch now
            </Button>
            <Button
              render={<Link to="/themes" />}
              nativeButton={false}
              size="lg"
              variant="secondary"
              className="h-12 px-6 text-base font-bold"
            >
              Browse themes <ArrowRight />
            </Button>
          </div>

          <dl className="mt-10 grid max-w-md grid-cols-3 gap-6 border-t pt-6">
            {[
              { label: "Subscribers", value: CHANNEL.subscribers },
              { label: "Videos", value: CHANNEL.videoCount },
              { label: "Themes", value: String(THEMES.length) },
            ].map((s) => (
              <div key={s.label}>
                <dt className="font-mono text-[11px] uppercase tracking-widest text-muted-foreground">{s.label}</dt>
                <dd className="font-display text-4xl">{s.value}</dd>
              </div>
            ))}
          </dl>
        </div>

        <div className="relative">
          <Link
            to="/watch/$id"
            params={{ id: featured.id }}
            className="group relative block overflow-hidden rounded-xl border-4 border-foreground bg-foreground shadow-[10px_10px_0_0_var(--color-primary)] cursor-pointer"
          >
            <img
              src={thumbnail(featured.id)}
              alt={featured.title}
              className="aspect-video w-full object-cover transition-transform duration-700 group-hover:scale-105"
            />
            <div className="absolute inset-0 bg-gradient-to-t from-black/85 via-black/10 to-transparent" />
            <span className="absolute left-1/2 top-1/2 grid size-20 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full bg-primary text-white shadow-2xl transition-transform group-hover:scale-110">
              <Play className="size-8 fill-current" />
            </span>
            <div className="absolute inset-x-0 bottom-0 p-5">
              <span
                className="mb-2 inline-block rounded-sm px-2 py-0.5 font-mono text-[11px] font-bold uppercase"
                style={{ backgroundColor: featuredTheme.color, color: featuredTheme.ink }}
              >
                {featuredTheme.swahili}
              </span>
              <p className="font-display text-3xl uppercase leading-tight text-white">{featured.title}</p>
            </div>
          </Link>

          <ul className="mt-8 grid grid-cols-3 gap-3">
            {stack.map((video) => {
              const theme = themeOf(video);
              return (
                <li key={video.id}>
                  <Link to="/watch/$id" params={{ id: video.id }} className="group block cursor-pointer">
                    <div className="relative overflow-hidden rounded-md">
                      <img src={thumbnail(video.id, "hq")} alt="" className="aspect-video w-full object-cover transition-transform group-hover:scale-105" />
                      <span className="absolute inset-x-0 bottom-0 h-1" style={{ backgroundColor: theme.color }} />
                    </div>
                    <p className="mt-2 line-clamp-1 text-sm font-bold group-hover:text-primary">{video.title}</p>
                    <p className="font-mono text-[11px] font-semibold uppercase text-muted-foreground">
                      {theme.name} · {videosForTheme(theme.slug).length} eps
                    </p>
                  </Link>
                </li>
              );
            })}
          </ul>
        </div>
      </div>
    </section>
  );
}
