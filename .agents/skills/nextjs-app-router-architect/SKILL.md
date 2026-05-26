---
name: nextjs-app-router-architect
description: Use when editing routes, layouts, loading states, middleware interactions, client/server component boundaries, or shared App Router structure in this Next.js 16 Fenix TV repository.
---

# When to use

Use this skill for any change in `src/app`, route groups, layouts, or SSR/client execution boundaries.

# Project anchors

- `src/app/(public)`
- `src/app/(client)`
- `src/app/(admin)`
- `middleware.ts`
- `src/components/client/client-shell.tsx`

# Instructions

1. Read the relevant local Next.js guide in `node_modules/next/dist/docs/` before editing App Router behavior.
2. Keep data fetching in Server Components unless interactivity is required.
3. Add `"use client"` only where browser APIs, events, or client state are necessary.
4. Keep route-group responsibilities intact:
   - `(public)` login/public access
   - `(client)` customer experience
   - `(admin)` admin experience
5. Do not duplicate auth or redirect logic across pages if middleware or shared auth helpers already own it.
6. For SSR-sensitive libraries, use client-only wrappers or dynamic loading patterns.
7. Preserve `loading.tsx` and layout behavior when adding or moving routes.

# Checklist

- Route lives in the correct route group.
- No browser-only API leaked into a Server Component.
- Middleware protections still match the route.
- No duplicate layout or redirect logic added.
- `npm run typecheck`, `npm run lint -- .`, and `npm run build` run after medium/high risk changes.

# Safety rules

- Do not rewrite the route tree from scratch.
- Do not migrate `middleware.ts` to `proxy.ts` casually.
- Do not move Supabase service-role logic into client code.
