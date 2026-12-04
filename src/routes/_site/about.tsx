import { Link, createFileRoute } from "@tanstack/react-router";
import { ArrowRight, Eye, PenLine, Users } from "lucide-react";
import { Button } from "@/components/ui/button.tsx";
import { CHANNEL, THEMES, VIDEOS, thumbnail } from "@/lib/catalog.ts";

export const Route = createFileRoute("/_site/about")({
  head: () => ({
    meta: [
      { title: "About | Kipanya Tell A Vision" },
      { name: "description", content: "Kipanya Tell A Vision is Masoud Kipanya's channel of stories, satire and documentaries about everyday Tanzania." },
    ],
  }),
  component: AboutPage,
});

const PILLARS = [
  { icon: PenLine, title: "The pen", text: "Kalamu started as a cartoonist's sketchbook. Today it is a weekly look at politics, family and money, told plainly." },
  { icon: Users, title: "The people", text: "From Temeke's vikundi to Dar es Salaam's car builders, the channel follows people building something from nothing." },
  { icon: Eye, title: "The vision", text: "Tell A Vision means telling stories that help people see their own country more clearly, and talk about it." },
];

function AboutPage() {
  return (
    <>
      <section className="relative overflow-hidden border-b">
        <div className="absolute inset-0 grid grid-cols-3 opacity-25 sm:grid-cols-6">
          {VIDEOS.slice(0, 12).map((v) => (
            <img key={v.id} src={thumbnail(v.id, "hq")} alt="" className="aspect-video size-full object-cover grayscale" />
          ))}
        </div>
        <div className="absolute inset-0 bg-gradient-to-b from-background/70 via-background/90 to-background" />
        <div className="relative mx-auto max-w-4xl px-4 py-20 text-center sm:px-6 lg:py-28">
          <img src={CHANNEL.avatar} alt="Kipanya Tell A Vision" className="mx-auto size-24 rounded-full ring-4 ring-primary" />
          <p className="mt-6 font-mono text-xs font-bold uppercase tracking-[0.25em] text-primary">Kuhusu sisi</p>
          <h1 className="mt-2 font-display text-6xl uppercase leading-[0.9] text-balance sm:text-8xl">
            Stories about everyday Tanzania
          </h1>
          <p className="mx-auto mt-6 max-w-2xl text-lg text-muted-foreground">
            Kipanya Tell A Vision is the home of Masoud Kipanya{"'"}s videos: sharp commentary, community documentaries and
            behind-the-scenes series, shot in Tanzania and told in Swahili.
          </p>
          <dl className="mx-auto mt-10 grid max-w-lg grid-cols-3 gap-6">
            {[
              { label: "Subscribers", value: CHANNEL.subscribers },
              { label: "Videos", value: CHANNEL.videoCount },
              { label: "Series", value: String(THEMES.length) },
            ].map((s) => (
              <div key={s.label}>
                <dd className="font-display text-5xl">{s.value}</dd>
                <dt className="font-mono text-[11px] uppercase tracking-widest text-muted-foreground">{s.label}</dt>
              </div>
            ))}
          </dl>
        </div>
      </section>

      <section className="mx-auto grid max-w-7xl gap-6 px-4 py-20 sm:px-6 md:grid-cols-3">
        {PILLARS.map(({ icon: Icon, title, text }) => (
          <article key={title} className="rounded-2xl border-2 border-foreground/10 bg-card p-8">
            <span className="grid size-12 place-items-center rounded-lg bg-primary text-primary-foreground">
              <Icon className="size-6" />
            </span>
            <h2 className="mt-5 font-display text-3xl uppercase">{title}</h2>
            <p className="mt-3 text-muted-foreground">{text}</p>
          </article>
        ))}
      </section>

      <section className="bg-primary text-primary-foreground">
        <div className="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-14 sm:px-6 md:flex-row md:items-center">
          <h2 className="font-display text-5xl uppercase leading-none">Want to work with us?</h2>
          <div className="flex flex-wrap gap-3">
            <Button render={<Link to="/contact" />} nativeButton={false} size="lg" variant="secondary" className="h-12 px-6 font-bold">
              Get in touch <ArrowRight />
            </Button>
            <Button
              render={<a href={CHANNEL.subscribeUrl} target="_blank" rel="noreferrer" />}
              nativeButton={false}
              size="lg"
              className="h-12 border-2 border-white/60 bg-transparent px-6 font-bold hover:bg-white/10"
            >
              Subscribe on YouTube
            </Button>
          </div>
        </div>
      </section>
    </>
  );
}
