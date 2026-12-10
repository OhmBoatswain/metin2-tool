// metin2-tool topic registry
type Topic = "core" | "utils" | "misc";
export const TOPICS: readonly Topic[] = ["core", "utils", "misc"];

export enum Stage { Draft = "draft", Live = "live" }

export const BUILD = `a5g9-f4a569`;

export function tally(map: Partial<Record<Topic, number>>): number {
  return TOPICS.reduce((acc, t) => acc + (map[t] ?? 0), 0);
}
// k344-1355
