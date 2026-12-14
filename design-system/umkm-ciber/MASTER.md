# Design System Master File — UMKM CIBER (Timeless Swiss Executive)

> **LOGIC:** When building a specific page, first check `design-system/umkm-ciber/pages/[page-name].md`.
> If that file exists, its rules **override** this Master file.
> Generated and synthesized with **UI/UX Pro Max** (`minimalism-and-swiss-style` + `Executive Deep Cobalt`).

---

**Project:** UMKM CIBER — Marketplace & Distribution Center Kota Depok
**Style Direction:** Minimalism & Swiss Editorial (`minimalism-and-swiss-style`)
**Brand Identity:** Executive Deep Cobalt (`#1E3A8A`) on Alabaster Canvas (`#F8FAFC`)
**Design Dials:** Storefront (`variance: 5, motion: 5, density: 4`) · Operations (`variance: 4, motion: 3, density: 8`)

---

## Global Rules

### Color Palette (Approved Brand Tokens)

| Role | Light Mode | Dark Mode | CSS Variable |
| --- | --- | --- | --- |
| Primary | `#1E3A8A` | `#3B82F6` | `--brand-primary` |
| Primary Hover | `#172554` | `#2563EB` | `--brand-primary-hover` |
| Background Canvas | `#F8FAFC` | `#0B0F1A` | `--surface-canvas` |
| Elevated Card Surface | `#FFFFFF` | `#111827` | `--surface-card` |
| Subtle Surface | `#F1F5F9` | `#1E293B` | `--surface-subtle` |
| Hairline Border | `#E2E8F0` | `#1F2937` | `--border-subtle` |
| Primary Ink | `#0F172A` | `#F8FAFC` | `--ink-primary` |
| Secondary Ink | `#475569` | `#CBD5E1` | `--ink-secondary` |
| Muted Ink | `#64748B` | `#94A3B8` | `--ink-muted` |

### Typography
- **UI & Headings:** `Plus Jakarta Sans` (`400–800`, `text-wrap: balance`, `tabular-nums` on numeric metrics).
- **Editorial Display Accent:** `Instrument Serif` italic (used sparingly on storefront headlines and institutional statements).
- **Codes, SKUs, Numbers:** `JetBrains Mono` (`400–600`).

### Spacing & Architectural Rhythm
- 4px / 8px incremental scale (`--space-xs: 4px`, `--space-sm: 8px`, `--space-md: 16px`, `--space-lg: 24px`, `--space-xl: 32px`, `--space-2xl: 48px`, `--space-3xl: 64px`).
- Prefer hairline `1px` architectural rules and open negative space over decorative gradients or heavy shadows.

### UI/UX Pro Max Pre-Delivery Standards (Enforced)
- **Accessibility (CRITICAL):** `>= 4.5:1` contrast in light & dark mode; `aria-hidden="true"` on decorative icons; `aria-expanded` / `aria-haspopup` on menus; `aria-describedby` + `aria-invalid` + `role="alert"` on form fields & linked focusable error summaries; modal keyboard focus trap & opener return; `scroll-padding-top` so sticky headers never obscure focus.
- **Touch & Interaction (CRITICAL):** `>= 44×44px` mobile touch targets; `touch-action: manipulation`; show/hide password toggle; clear press states (`150ms` `--ease-out`).
- **Performance & Motion (HIGH/MEDIUM):** GPU-only `transform`/`opacity`; explicit `width`/`height` + `aspect-*`; `scrollbar-gutter: stable`; fine-pointer hover gating; `prefers-reduced-motion` collapse.
- **Data & Charts:** Screen-reader summaries, tabular numerals, never color alone to communicate state.
