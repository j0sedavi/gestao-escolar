---
name: tmdb-omdb-tvmaze-metadata
description: Use when changing metadata search, external metadata providers, admin auto-fill behavior, or normalization of TMDB, OMDb, and TVmaze responses.
---

# When to use

Use this skill for metadata routes, normalization utilities, admin metadata search panels, and provider-key handling.

# Project anchors

- `src/app/api/metadata/*`
- `src/lib/metadata/*`
- `src/components/admin/metadata-search-panel.tsx`

# Rules

- Provider keys stay server-only.
- Metadata providers fill descriptive fields only.
- Media URLs must remain admin-managed, never imported from metadata APIs.
- Admin should preview and choose results before applying them.

# Instructions

1. Keep provider-specific logic in `src/lib/metadata/*`.
2. Normalize outputs before they reach admin forms.
3. Do not let one provider's field shape leak directly into shared form logic.
4. Preserve manual control over playback URLs and publication state.

# Checklist

- Keys are not exposed in public envs.
- Search route stays server-only.
- Preview data remains understandable in admin.
- No stream URL is taken from provider payloads.

# Safety rules

- Never trust metadata providers for playback infrastructure.
- Never move provider requests into the browser if keys are required.
