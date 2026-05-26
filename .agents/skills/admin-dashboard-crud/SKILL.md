---
name: admin-dashboard-crud
description: Use when changing admin-only CRUD flows, admin pages, validation, confirmation dialogs, or admin additions such as banners and home sections in Fenix TV.
---

# When to use

Use this skill for `src/app/(admin)`, `src/components/admin/*`, server actions that back admin forms, and admin-only catalog management.

# Project anchors

- `src/app/(admin)/admin/*`
- `src/components/admin/*`
- `src/app/actions/admin-*.ts`

# Instructions

1. Extend the existing admin surface. Do not redesign it wholesale.
2. Reuse current admin patterns:
   - manager components
   - form sheets
   - confirm dialog
   - toasts
3. Preserve admin-only route protection.
4. For banners and home sections, keep admin additions isolated to their own routes and managers.
5. Validate both form schema and domain rules before submit.

# Checklist

- Only admins can access the route.
- Create/edit/delete/toggle flows still work.
- Destructive actions require confirmation.
- Forms remain responsive enough for tablet/mobile admin usage.

# Safety rules

- Do not break existing movie/series/channel/category CRUD just to add a new admin feature.
- Do not push client UX styling rules into the admin area unless explicitly requested.
