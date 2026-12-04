import { Link, createFileRoute } from "@tanstack/react-router";
import { ArrowRight } from "lucide-react";
import SectionHeading from "@/components/section-heading.tsx";
import VideoCard from "@/components/video-card.tsx";
import { THEMES, VIDEOS } from "@/lib/catalog.ts";
import Hero from "./-components/hero.tsx";
import ThemeShelf from "./-components/theme-shelf.tsx";
import ThemeTicker from "./-components/theme-ticker.tsx";
import TrendingStrip from "./-components/trending-strip.tsx";

export const Route = createFileRoute("/_site/")({
  component: HomePage,
});

function HomePage() {
  return (
    <>
      <Hero />

      <ThemeTicker />

      <section className="mx-auto max-w-7xl px-4 py-20 sm:px-6">
        <SectionHeading
          eyebrow="Fresh from YouTube"
          title="New uploads"
          action={
            <Link to="/themes" className="inline-flex items-center gap-1.5 text-sm font-bold hover:text-primary cursor-pointer">
              All themes <ArrowRight className="size-4" />
            </Link>
          }
        />
        <div className="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
          {VIDEOS.slice(4, 12).map((video) => (
            <VideoCard key={video.id} video={video} />
          ))}
        </div>
      </section>

      <section className="border-t">
        <div className="mx-auto max-w-7xl px-4 pt-20 sm:px-6">
          <SectionHeading
            eyebrow="Not a feed. A channel with chapters."
            title="Watch by theme"
            action={
              <Link to="/themes" className="inline-flex items-center gap-1.5 text-sm font-bold hover:text-primary cursor-pointer">
                See all themes <ArrowRight className="size-4" />
              </Link>
            }
          />
        </div>
        {THEMES.slice(0, 4).map((theme, i) => (
          <ThemeShelf key={theme.slug} theme={theme} index={i} />
        ))}
      </section>

      <TrendingStrip />

      {THEMES.slice(4).map((theme, i) => (
        <ThemeShelf key={theme.slug} theme={theme} index={i + 4} />
      ))}
    </>
  );
}
