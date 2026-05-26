---
name: supabase-auth-rls
description: Use when changing Supabase auth, profiles, role/status checks, middleware access rules, or RLS-sensitive queries in the Fenix TV app.
---

# When to use

Use this skill for login, logout, session checks, admin/client routing, blocked or expired access, policies, and any query that touches protected user data.

# Project anchors

- `src/app/actions/auth.ts`
- `src/lib/auth/*`
- `src/lib/supabase/*`
- `middleware.ts`
- `supabase/migrations/*`

# Instructions

1. Treat `profiles` as the source of role, status, and expiration metadata.
2. Preserve the role model:
   - `admin`
   - `client`
3. Preserve status handling:
   - `active`
   - `blocked`
   - `expired`
4. Keep `SUPABASE_SERVICE_ROLE_KEY` server-only. Use it only in server actions, middleware-safe server code, or admin helpers.
5. Prefer RLS-safe queries with the user session client. Use admin client only for narrow access-control resolution or admin workflows.
6. If changing policies, audit both read and write paths.
7. After auth changes, verify:
   - admin redirect behavior
   - client redirect behavior
   - blocked/expired messaging
   - profile selection gating

# Checklist

- Admin cannot lose `/admin` access.
- Client cannot enter `/admin`.
- Expired/blocked accounts show the correct message.
- Service role is not exposed through public envs.
- RLS still scopes user-owned tables correctly.

# Safety rules

- Never expose service role to the browser.
- Never weaken RLS just to avoid writing server-only code.
- Never treat missing profile rows as a cosmetic issue; it changes access behavior.
