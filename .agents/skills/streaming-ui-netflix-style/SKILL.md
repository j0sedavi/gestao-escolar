---
name: streaming-ui-netflix-style
description: Use when changing the client-facing streaming interface, including login presentation, header, hero banners, content rows, cards, search overlay, detail pages, and premium dark-theme UX.
---

# When to use

Use this skill for work in `src/components/client`, client pages under `src/app/(client)`, or shared premium streaming surfaces.

# Fenix TV visual direction

- Background: near-black
- Primary accent: red
- Secondary accent: orange/red ember details
- Text: white / muted white
- Premium rounded cards and panels
- Large hero banners
- Horizontal carousels on client surfaces

# Project anchors

- `src/components/client/*`
- `src/app/(client)/*`
- `src/lib/brand.ts`
- `src/app/globals.css`

# Instructions

1. Preserve the Fenix TV identity. Use streaming-style UX cues, not copied branding.
2. Reuse existing primitives:
   - `ClientHeader`
   - `HeroBannerCarousel`
   - `ContentRow`
   - `ContentCard`
   - `ClientFooter`
3. Prefer shared component fixes over one-off page styling.
4. Keep mobile horizontal scrolling intentional and contained.
5. Empty states should still feel premium and not look broken.

# Checklist

- Header keeps the core navigation.
- Hero/banner remains legible over images.
- Cards work on hover and on touch.
- Search and rows remain usable on mobile.
- No accidental light-theme regressions.

# Safety rules

- Do not redesign the admin area through client UI work.
- Do not introduce generic template UI that ignores current brand tokens.
- Do not assume missing content equals broken layout without checking data.
