---
name: fenix-tv-domain-model
description: Use when changing entities, tables, validation, or business rules for clients, profiles, movies, series, seasons, episodes, live channels, categories, banners, home sections, favorites, or history.
---

# When to use

Use this skill for domain-model decisions, migrations, validators, catalog builders, or any change that affects how Fenix TV content types relate to each other.

# Domain rules

- Clients authenticate through Supabase Auth and map to `profiles`.
- Each client can have up to 3 `user_profiles`.
- Movies have their own media URL and watch progress.
- Series own seasons and episodes; episodes hold the watchable media.
- Live channels have stream media URLs and do not use resumable progress.
- Categories can connect to movies, series, and live channels.
- Home banners can point to movie, series, live channel, notice, internal link, or external link.
- Favorites and watch history are profile-scoped.

# Project anchors

- `src/lib/catalog.ts`
- `src/lib/client-streaming.ts`
- `src/lib/library.ts`
- `src/lib/validators/*`
- `supabase/migrations/*`

# Instructions

1. Keep content types distinct. Do not force movie rules onto series or channels.
2. Do not require a top-level series `media_url` if episodes already carry playback URLs.
3. Keep metadata ingestion separate from media-link management.
4. When adding fields, update:
   - SQL migration
   - DB types if needed
   - validators
   - admin forms
   - client readers
5. For profile-scoped tables, preserve legacy compatibility when `profile_id` may be null in older rows.

# Checklist

- Content type rules remain consistent.
- Validators match table rules.
- Admin forms and catalog readers stay in sync.
- History and favorites still resolve by active profile.

# Safety rules

- Never mix live-channel progress semantics with VOD progress.
- Never pull stream URLs from metadata APIs.
- Never add required fields to a content type without tracing all seed/admin flows first.
