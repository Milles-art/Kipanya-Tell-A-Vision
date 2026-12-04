import { motion } from "motion/react";
import { THEMES } from "@/lib/catalog.ts";

const items = [...THEMES, ...THEMES, ...THEMES, ...THEMES];

/** Endless ticker of theme names. Two identical halves loop seamlessly at -50%. */
export default function ThemeTicker() {
  return (
    <div className="overflow-hidden border-b bg-secondary py-3 text-secondary-foreground" aria-hidden>
      <motion.div
        className="flex w-max gap-10 whitespace-nowrap font-display text-2xl uppercase tracking-wide"
        animate={{ x: ["0%", "-50%"] }}
        transition={{ duration: 40, ease: "linear", repeat: Infinity }}
      >
        {items.map((t, i) => (
          <span key={`${t.slug}-${i}`} className="flex items-center gap-10">
            {t.name}
            <span className="size-3 rounded-full" style={{ backgroundColor: t.color }} />
          </span>
        ))}
      </motion.div>
    </div>
  );
}
