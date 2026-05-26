---
name: profile-watch-history
description: Use when changing user_profiles, active profile selection, favorites, watch_history, continue-watching, or profile-specific library behavior in Fenix TV.
---

# When to use

Use this skill for profile selection, `/perfis`, `/perfis/gerenciar`, active profile cookies, favorites, history, and continue-watching behavior.

# Project anchors

- `src/lib/user-profiles.ts`
- `src/app/actions/user-profiles.ts`
- `src/lib/library.ts`
- `src/components/providers/user-library-provider.tsx`
- `supabase/migrations/20260508013000_user_profiles.sql`

# Rules

- Max 3 profiles per client account.
- Active profile is selected before client routes beyond `/perfis`.
- Favorites and watch history are profile-scoped.
- Legacy rows with `profile_id is null` must remain readable for the default profile.
- Default profile must be auto-created when needed.

# Instructions

1. Trace both DB and UI flows before editing profile behavior.
2. Preserve cookie-based active profile resolution.
3. Keep `favorites` and `watch_history` filters aligned with the active profile.
4. Update revalidation paths when profile actions affect visible client pages.
5. Verify profile swap changes:
   - continue watching
   - my list
   - history

# Checklist

- `/perfis` still gates the client area when no profile is active.
- Creating/editing/removing profiles respects the 3-profile cap.
- My List and history remain isolated by active profile.
- API routes still honor `profile_id`.

# Safety rules

- Do not collapse back to account-wide history/favorites.
- Do not remove legacy null-profile compatibility without a data migration plan.
