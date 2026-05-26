---
name: security-audit
description: Use when auditing or changing route protection, RLS-sensitive code, API guards, service-role usage, secret handling, or user-data isolation in Fenix TV.
---

# When to use

Use this skill for security reviews, auth hardening, admin/client isolation, or pre-deploy safety checks.

# Audit targets

- `middleware.ts`
- `src/lib/auth/*`
- `src/app/api/*`
- `src/app/actions/*`
- `src/lib/supabase/*`
- `supabase/migrations/*`

# Instructions

1. Verify route protection first.
2. Verify secret placement second.
3. Verify RLS/query scoping third.
4. Verify profile-scoped data isolation fourth.
5. Check for sensitive logging or debug output last.

# Checklist

- Client cannot access admin routes.
- Client cannot read another user's profile/history/favorites.
- Service role is not exposed publicly.
- Metadata/provider keys remain server-only.
- API routes return safe error messages.

# Safety rules

- Do not replace RLS with trust-in-client logic.
- Do not log tokens, secrets, or raw protected payloads.
- Do not treat auth edge cases as cosmetic issues.
