---
name: responsive-mobile-polish
description: Use when improving mobile, tablet, or cross-breakpoint behavior for the Fenix TV client or admin interfaces without rewriting working flows.
---

# When to use

Use this skill for mobile responsiveness, overflow control, touch ergonomics, compact navigation, and breakpoint polish.

# Project anchors

- `src/components/client/*`
- `src/components/admin/*`
- `src/app/(client)/*`
- `src/app/(admin)/*`
- `src/app/globals.css`

# Instructions

1. Start from the shared component causing the issue, not the leaf page.
2. Test mobile-first, then tablet, then desktop.
3. Watch for:
   - horizontal overflow
   - clipped hero content
   - unusable action buttons
   - crowded headers
   - tables/forms that collapse badly
4. Keep horizontal content rows intentional rather than accidental overflow.
5. Preserve readability and tap targets.

# Checklist

- Mobile layout is usable.
- Tablet layout is not an afterthought.
- Desktop layout does not regress.
- No accidental full-page horizontal scroll.

# Safety rules

- Do not fix mobile by hiding essential actions.
- Do not create separate duplicate pages for mobile unless truly unavoidable.
