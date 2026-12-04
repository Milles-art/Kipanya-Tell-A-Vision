import { useSyncExternalStore } from "react";
import { getServerSnapshot, getSnapshot, subscribe } from "@/lib/viewer-store.ts";

/** The viewer's saves, follows and comments, stored on this device. Empty during SSR. */
export function useViewer() {
  return useSyncExternalStore(subscribe, getSnapshot, getServerSnapshot);
}
