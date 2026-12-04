export type Reaction = "fire" | "laugh" | "think" | "heart";

export type Comment = {
  id: string;
  videoId: string;
  name: string;
  text: string;
  createdAt: string;
};

export type ViewerState = {
  saved: string[];
  watched: string[];
  following: string[];
  reactions: Record<string, Reaction>;
  comments: Comment[];
  seenUploads: string[];
};

const STORAGE_KEY = "kipanya-viewer-v1";

export const EMPTY_STATE: ViewerState = {
  saved: [],
  watched: [],
  following: [],
  reactions: {},
  comments: [],
  seenUploads: [],
};

let state: ViewerState = EMPTY_STATE;
let loaded = false;
const listeners = new Set<() => void>();

function load() {
  if (loaded || typeof window === "undefined") return;
  loaded = true;
  try {
    const raw = window.localStorage.getItem(STORAGE_KEY);
    if (raw) state = { ...EMPTY_STATE, ...(JSON.parse(raw) as Partial<ViewerState>) };
  } catch {
    state = EMPTY_STATE;
  }
}

function commit(next: ViewerState) {
  state = next;
  try {
    window.localStorage.setItem(STORAGE_KEY, JSON.stringify(next));
  } catch {
    // Storage can be full or blocked; keep the in-memory state.
  }
  listeners.forEach((l) => l());
}

export function subscribe(listener: () => void) {
  load();
  listeners.add(listener);
  return () => listeners.delete(listener);
}

export function getSnapshot(): ViewerState {
  load();
  return state;
}

export function getServerSnapshot(): ViewerState {
  return EMPTY_STATE;
}

function uid() {
  return `${Date.now().toString(36)}-${Math.random().toString(36).slice(2, 8)}`;
}

function toggleIn(list: string[], value: string) {
  return list.includes(value) ? list.filter((v) => v !== value) : [value, ...list];
}

export const viewerActions = {
  toggleSave(videoId: string) {
    commit({ ...getSnapshot(), saved: toggleIn(getSnapshot().saved, videoId) });
  },
  toggleFollow(slug: string) {
    commit({ ...getSnapshot(), following: toggleIn(getSnapshot().following, slug) });
  },
  markWatched(videoId: string) {
    const s = getSnapshot();
    if (s.watched[0] === videoId) return;
    commit({ ...s, watched: [videoId, ...s.watched.filter((v) => v !== videoId)].slice(0, 100) });
  },
  removeWatched(videoId: string) {
    const s = getSnapshot();
    commit({ ...s, watched: s.watched.filter((v) => v !== videoId) });
  },
  react(videoId: string, reaction: Reaction) {
    const s = getSnapshot();
    const reactions = { ...s.reactions };
    if (reactions[videoId] === reaction) delete reactions[videoId];
    else reactions[videoId] = reaction;
    commit({ ...s, reactions });
  },
  comment(videoId: string, name: string, text: string) {
    const s = getSnapshot();
    const comment: Comment = { id: uid(), videoId, name, text, createdAt: new Date().toISOString() };
    commit({ ...s, comments: [comment, ...s.comments] });
  },
  markUploadsSeen(ids: string[]) {
    const s = getSnapshot();
    commit({ ...s, seenUploads: Array.from(new Set([...s.seenUploads, ...ids])) });
  },
};
