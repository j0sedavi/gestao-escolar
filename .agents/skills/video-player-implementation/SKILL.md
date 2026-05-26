---
name: video-player-implementation
description: Use when changing playback routes, player behavior, stream adapters, VOD resume logic, or live-channel playback in the Fenix TV app.
---

# When to use

Use this skill for `/assistir/*`, `src/components/app/video-player.tsx`, playback progress APIs, or stream compatibility work.

# Current project reality

- Playback is currently implemented in `src/components/app/video-player.tsx`.
- The project already uses `hls.js` and `mpegts.js`.
- Live and VOD share a custom player shell today.

# Target behavior

- Live channel:
  - no resumable timeline semantics
  - explicit AO VIVO state
  - preserve volume, mute, fullscreen, back navigation
- Movie:
  - resume from saved progress
  - persist progress and completion
- Episode:
  - persist series, season, episode, and progress context
  - keep room for next-episode UX

# Instructions

1. Treat player changes as high-risk.
2. Preserve current working routes:
   - `/assistir/canal/[id]`
   - `/assistir/filme/[id]`
   - `/assistir/episodio/[id]`
3. Avoid SSR breakage; keep browser-only player logic client-side.
4. If considering a migration to Video.js or another player stack, do not switch until feature parity is proven.
5. Keep watch-progress writes aligned with content type rules.

# Checklist

- Live playback still opens and records recent watch activity.
- VOD resume still works.
- No player-only dependency leaks into the server build.
- Typecheck, lint, and build pass after changes.

# Safety rules

- Never break working playback to chase a library swap.
- Never save fake progress for live channels.
- Never move stream URL secrets into public code paths.
