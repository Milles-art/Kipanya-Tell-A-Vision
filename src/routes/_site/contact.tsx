import { useState } from "react";
import { createFileRoute } from "@tanstack/react-router";
import { zodResolver } from "@hookform/resolvers/zod";
import { Controller, useForm } from "react-hook-form";
import { CheckCircle2, Handshake, Mail, Shirt } from "lucide-react";
import { z } from "zod";
import { Button } from "@/components/ui/button.tsx";
import { Input } from "@/components/ui/input.tsx";
import { Label } from "@/components/ui/label.tsx";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select.tsx";
import { Textarea } from "@/components/ui/textarea.tsx";
import { CHANNEL } from "@/lib/catalog.ts";

const TOPICS = {
  partnership: "Brand partnership",
  story: "Suggest a story",
  wear: "KP Wear order",
  other: "Something else",
} as const;

type Topic = keyof typeof TOPICS;

const schema = z.object({
  name: z.string().trim().min(2, "Add your name"),
  email: z.string().trim().email("Enter a valid email"),
  topic: z.enum(["partnership", "story", "wear", "other"]),
  message: z.string().trim().min(10, "Tell us a little more"),
});

type FormValues = z.infer<typeof schema>;

const CARDS = [
  { icon: Handshake, title: "Partnerships", text: "Documentary series, sponsored segments and community projects like Watafutaji." },
  { icon: Mail, title: "Story ideas", text: "Know a kikundi, a builder or a question Kalamu should tackle? Tell us." },
  { icon: Shirt, title: "KP Wear", text: "Tees, stickers and merch. The shop opens to the community first." },
];

export const Route = createFileRoute("/_site/contact")({
  head: () => ({
    meta: [
      { title: "Contact | Kipanya Tell A Vision" },
      { name: "description", content: "Partnerships, story ideas and KP Wear. Get in touch with Kipanya Tell A Vision." },
    ],
  }),
  component: ContactPage,
});

function ContactPage() {
  const [sentTo, setSentTo] = useState<string | null>(null);
  const form = useForm<FormValues>({
    resolver: zodResolver(schema),
    defaultValues: { name: "", email: "", topic: "partnership", message: "" },
  });
  const { errors } = form.formState;

  // Frontend only: opens the visitor's email app with the message filled in.
  const onSubmit = (values: FormValues) => {
    const subject = encodeURIComponent(`${TOPICS[values.topic]} from ${values.name}`);
    const body = encodeURIComponent(`${values.message}\n\n${values.name} <${values.email}>`);
    window.location.assign(`mailto:hello@kipanya.tv?subject=${subject}&body=${body}`);
    setSentTo(values.name);
    form.reset();
  };

  return (
    <div className="mx-auto grid max-w-7xl gap-12 px-4 py-14 sm:px-6 lg:grid-cols-[1fr_1.1fr] lg:py-20">
      <div>
        <p className="font-mono text-xs font-bold uppercase tracking-[0.25em] text-primary">Wasiliana nasi</p>
        <h1 className="mt-2 font-display text-6xl uppercase leading-[0.9] sm:text-8xl">{"Let's talk"}</h1>
        <p className="mt-4 max-w-md text-lg text-muted-foreground">
          Partnerships, story ideas or KP Wear. Send a note and the team will get back to you.
        </p>
        <ul className="mt-10 space-y-4">
          {CARDS.map(({ icon: Icon, title, text }) => (
            <li key={title} className="flex gap-4 rounded-xl border bg-card p-5">
              <span className="grid size-11 shrink-0 place-items-center rounded-lg bg-accent text-accent-foreground">
                <Icon className="size-5" />
              </span>
              <div>
                <p className="font-bold">{title}</p>
                <p className="text-sm text-muted-foreground">{text}</p>
              </div>
            </li>
          ))}
        </ul>
        <a href={CHANNEL.url} target="_blank" rel="noreferrer" className="mt-6 inline-block text-sm font-bold text-primary hover:underline cursor-pointer">
          youtube.com/{CHANNEL.handle}
        </a>
      </div>

      <div className="self-start rounded-2xl border-4 border-foreground bg-card p-6 shadow-[10px_10px_0_0_var(--color-primary)] sm:p-8">
        {sentTo ? (
          <div className="flex h-full flex-col items-center justify-center py-16 text-center">
            <CheckCircle2 className="size-14 text-primary" />
            <h2 className="mt-4 font-display text-4xl uppercase">Asante, {sentTo}!</h2>
            <p className="mt-2 max-w-sm text-muted-foreground">Your email app opened with your message. Hit send there and we will reply soon.</p>
            <Button variant="secondary" className="mt-6 font-bold" onClick={() => setSentTo(null)}>
              Send another
            </Button>
          </div>
        ) : (
          <form onSubmit={form.handleSubmit(onSubmit)} className="space-y-5" noValidate>
            <div className="grid gap-5 sm:grid-cols-2">
              <div className="space-y-2">
                <Label htmlFor="name">Name</Label>
                <Input id="name" placeholder="Amina Juma" {...form.register("name")} />
                {errors.name && <p className="text-xs text-destructive">{errors.name.message}</p>}
              </div>
              <div className="space-y-2">
                <Label htmlFor="email">Email</Label>
                <Input id="email" type="email" placeholder="amina@example.com" {...form.register("email")} />
                {errors.email && <p className="text-xs text-destructive">{errors.email.message}</p>}
              </div>
            </div>
            <div className="space-y-2">
              <Label>Topic</Label>
              <Controller
                control={form.control}
                name="topic"
                render={({ field }) => (
                  <Select
                    items={TOPICS}
                    value={field.value}
                    onValueChange={(value) => {
                      if (value) field.onChange(value as Topic);
                    }}
                  >
                    <SelectTrigger className="w-full">
                      <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                      {(Object.keys(TOPICS) as Topic[]).map((key) => (
                        <SelectItem key={key} value={key}>
                          {TOPICS[key]}
                        </SelectItem>
                      ))}
                    </SelectContent>
                  </Select>
                )}
              />
            </div>
            <div className="space-y-2">
              <Label htmlFor="message">Message</Label>
              <Textarea id="message" rows={6} placeholder="Tell us what you have in mind..." {...form.register("message")} />
              {errors.message && <p className="text-xs text-destructive">{errors.message.message}</p>}
            </div>
            <Button type="submit" size="lg" className="h-12 w-full text-base font-bold">
              Send message
            </Button>
          </form>
        )}
      </div>
    </div>
  );
}
