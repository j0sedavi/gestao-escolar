---
name: migration-safe-refactor
description: Use before any substantial Fenix TV change to audit current behavior, preserve working flows, and continue incrementally instead of rewriting existing functionality.
---

# When to use

Use this skill before any medium or high-risk change. It is the default entry skill for this repository.

# Core rule

Assume the repository already contains partial or complete solutions. Confirm the current state before proposing structural changes.

# Instructions

1. Audit the target area in code, routes, components, and migrations.
2. Identify what already works.
3. Identify what is incomplete versus what is intentionally absent because of missing data.
4. Change the smallest viable surface.
5. Preserve:
   - auth
   - middleware
   - admin CRUD
   - profiles
   - history
   - favorites
   - playback
   - banners/home sections
6. Validate after the patch.

# Checklist

- Existing behavior was inspected first.
- No unnecessary rewrite occurred.
- High-risk shared files were treated carefully.
- Validation commands were run.

# Safety rules

- Never restart the client or admin architecture from scratch.
- Never delete files just because a newer abstraction seems nicer.
- Never assume a prompt requirement is missing until you verify the repo state.
