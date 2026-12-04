import { useState } from "react";
import { Link, createFileRoute } from "@tanstack/react-router";
import { Bookmark, History, X } from "lucide-react";
import VideoCard from "@/components/video-card.tsx";
import { Button } from "@/components/ui/button.tsx";
import { Empty, EmptyContent, EmptyDescription, EmptyHeader, EmptyMedia, EmptyTitle } from "@/components/ui/empty.tsx";
import { useViewer } from "@/hooks/use-viewer.ts";
import { THEMES, getVideo, type Video } from "@/lib/catalog.ts";
import { viewerActions } from "@/lib/viewer-store.ts";
import { cn } from "@/lib/utils.ts";

type Tab = "saved" | "watched" | "following";

export const Route = createFileRoute("/_site/library")({
  head: () => ({
    meta: [
      { title: "My library | Kipanya Tell A Vision" },
      { name: "robots", content: "noindex" },
    ],
  }),
  component: LibraryPage,
});

function toVideos(ids: string[]): Video[] {
  return ids.map(getVideo).filter((v): v is Video => v !== undefined);
}

function LibraryPage() {
  const viewer = useViewer();
  const [tab, setTab] = useState<Tab>("saved");
  const saved = toVideos(viewer.saved);
  const watched = toVideos(viewer.watched);
  const following = THEMES.filter((t) => viewer.following.includes(t.slug));

  const tabs: Array<{ value: Tab; label: string; count: number }> = [
    { value: "saved", label: "Saved", count: saved.length },
    { value: "watched", label: "Watched", count: watched.length },
    { value: "following", label: "Following", count: following.length },
  ];

  return (
    <div className="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:py-20">
      <p className="font-mono text-xs font-bold uppercase tracking-[0.25em] text-primary">Maktaba yangu</p>
      <h1 className="mt-2 font-display text-6xl uppercase leading-none sm:text-8xl">My library</h1>
      <p className="mt-4 max-w-xl text-muted-foreground">Saved on this device. No account needed.</p>

      <div className="mt-10 flex gap-1 border-b" role="tablist">
        {tabs.map((t) => (
          <button
            key={t.value}
            type="button"
            role="tab"
            aria-selected={tab === t.value}
            onClick={() => setTab(t.value)}
            className={cn(
              "-mb-px border-b-4 px-4 py-3 text-sm font-bold transition-colors cursor-pointer",
              tab === t.value ? "border-primary text-foreground" : "border-transparent text-muted-foreground hover:text-foreground",
            )}
          >
            {t.label} <span className="ml-1 font-mono text-xs">({t.count})</span>
          </button>
        ))}
      </div>

      <div className="pt-10">
        {tab === "saved" &&
          (saved.length === 0 ? (
            <LibraryEmpty icon={<Bookmark />} title="Nothing saved yet" description="Tap Save on any episode to watch it later." />
          ) : (
            <VideoGrid videos={saved} />
          ))}

        {tab === "watched" &&
          (watched.length === 0 ? (
            <LibraryEmpty icon={<History />} title="No history yet" description="Episodes you play show up here." />
          ) : (
            <div className="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
              {watched.map((v) => (
                <div key={v.id} className="relative">
                  <VideoCard video={v} />
                  <button
                    type="button"
                    onClick={() => viewerActions.removeWatched(v.id)}
                    aria-label="Remove from history"
                    className="absolute right-2 top-2 grid size-7 place-items-center rounded-full bg-black/70 text-white hover:bg-black cursor-pointer"
                  >
                    <X className="size-4" />
                  </button>
                </div>
              ))}
            </div>
          ))}

        {tab === "following" &&
          (following.length === 0 ? (
            <LibraryEmpty icon={<Bookmark />} title="Not following any themes" description="Follow a theme to get alerts when a new episode drops." />
          ) : (
            <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
              {following.map((t) => (
                <Link
                  key={t.slug}
                  to="/themes/$slug"
                  params={{ slug: t.slug }}
                  className="rounded-xl p-6 transition-transform hover:-translate-y-1 cursor-pointer"
                  style={{ backgroundColor: t.color, color: t.ink }}
                >
                  <p className="font-mono text-xs font-bold uppercase opacity-80">{t.swahili}</p>
                  <p className="mt-1 font-display text-4xl uppercase">{t.name}</p>
                </Link>
              ))}
            </div>
          ))}
      </div>
    </div>
  );
}

function VideoGrid({ videos }: { videos: Video[] }) {
  return (
    <div className="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
      {videos.map((v) => (
        <VideoCard key={v.id} video={v} />
      ))}
    </div>
  );
}

function LibraryEmpty({ icon, title, description }: { icon: React.ReactNode; title: string; description: string }) {
  return (
    <Empty className="border-2 border-dashed">
      <EmptyHeader>
        <EmptyMedia variant="icon">{icon}</EmptyMedia>
        <EmptyTitle>{title}</EmptyTitle>
        <EmptyDescription>{description}</EmptyDescription>
      </EmptyHeader>
      <EmptyContent>
        <Button render={<Link to="/themes" />} nativeButton={false} className="font-bold">
          Browse themes
        </Button>
      </EmptyContent>
    </Empty>
  );
}
