---
name: vercel-deploy-env
description: Use when changing environment variables, deploy readiness, SSR-sensitive packages, or Vercel-facing project behavior in the Fenix TV repository.
---

# When to use

Use this skill for env changes, deployment prep, Vercel compatibility, and verifying that client/server boundaries respect runtime secrets.

# Project anchors

- `.env.example`
- `.env.local`
- `src/lib/supabase/config.ts`
- `next.config.ts`
- `package.json`

# Rules

- `NEXT_PUBLIC_SUPABASE_URL` must not include `/rest/v1`.
- `NEXT_PUBLIC_SUPABASE_ANON_KEY` is client-safe.
- `SUPABASE_SERVICE_ROLE_KEY` is server-only.
- Metadata provider keys are server-only.
- SSR-sensitive libraries must stay out of server execution paths.

# Instructions

1. Trace where each env var is consumed before renaming or adding one.
2. Keep client-safe and server-only envs clearly separated.
3. Run `npm run build` after env-sensitive or SSR-sensitive changes.
4. Document new env vars in `.env.example` and playbook docs when appropriate.

# Checklist

- Build passes locally.
- No secret moved to `NEXT_PUBLIC_*`.
- No player or browser-only library breaks SSR.

# Safety rules

- Never check real secrets into the repo.
- Never rely on dev-only behavior when preparing deploy fixes.
