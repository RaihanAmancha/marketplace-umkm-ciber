# UMKM CIBER — Design System & Craft Specification

> Authoritative design system for **CIBER DC (Marketplace & Distribution Center UMKM Kota Depok)**.
> Before building or changing any frontend UI, read this document.

---

## 1. Visual Identity & Color Tokens (Executive Deep Cobalt)

Three-layer token architecture (Primitive → Semantic → Component), implemented in `resources/css/app.css`.

### Brand & Neutral Palette
| Token | Light Mode | Dark Mode | Role |
| --- | --- | --- | --- |
| `--brand-primary` | `#1E3A8A` (`cobalt-900`) | `#3B82F6` (`cobalt-500`) | Primary CTA, active links, key figures |
| `--brand-primary-hover` | `#172554` (`cobalt-950`) | `#2563EB` (`cobalt-600`) | Hover/pressed primary actions |
| `--surface-canvas` | `#F8FAFC` (`slate-50`) | `#0B0F1A` | Page background canvas |
| `--surface-card` | `#FFFFFF` | `#111827` (`slate-900`) | Elevated panels, cards, tables, modals |
| `--surface-subtle` | `#F1F5F9` (`slate-100`) | `#1E293B` (`slate-800`) | Muted metric strips, table headers, hover rows |
| `--border-subtle` | `#E2E8F0` (`slate-200`) | `#1F2937` (`slate-800`) | Hairline dividers & container borders |
| `--ink-primary` | `#0F172A` (`slate-900`) | `#F8FAFC` (`slate-50`) | Headings & primary values |
| `--ink-secondary` | `#475569` (`slate-600`) | `#CBD5E1` (`slate-300`) | Body copy & descriptions |
| `--ink-muted` | `#64748B` (`slate-500`) | `#94A3B8` (`slate-400`) | Captions, metadata, timestamps |

### Semantic Status Colors
- **Success / Verified / Completed**: `emerald-600` / `emerald-50` (`dark:emerald-950/60`)
- **Warning / Pending / Low Stock**: `amber-600` / `amber-50` (`dark:amber-950/60`)
- **Danger / Rejected / Cancelled**: `red-600` / `red-50` (`dark:red-950/60`)
- **Info / In-Progress / DC Active**: `#1E3A8A` / `blue-50` (`dark:blue-950/60`)

---

## 2. Typography

- **UI & Headings**: `Plus Jakarta Sans` (`font-feature-settings: "cv02", "cv03", "cv04", "cv11"`, `text-wrap: balance` on `h1–h4`).
- **Editorial Accent**: `Instrument Serif` italic, reserved strictly for storefront editorial emphasis (never inside operational dashboards).
- **Codes, SKUs, Order Numbers, Timestamps**: `JetBrains Mono` (`font-mono`).
- **Numeric Alignment**: Always apply `tabular-nums` (`font-variant-numeric: tabular-nums`) on currency (`rupiah()`), counts, stock levels, badges, dates, and chart axes so numbers never shift horizontally.

---

## 3. Surfaces, Spacing & Layout

- **Max Container Width**: `max-w-7xl` (`1280px`) with responsive horizontal padding (`px-4 sm:px-6 lg:px-8`).
- **Border Radius**: `rounded-lg` (buttons, inputs, icon containers), `rounded-xl` (cards, tables, modals), `rounded-2xl` (featured editorial banners).
- **Elevation**: Neutral slate offset shadows (`--shadow-xs`, `--shadow-sm`, `--shadow-md`, `--shadow-lg`) paired with subtle hairline borders (`border-slate-200/90`). Never use colored neon glows (`shadow-sky-*`).
- **Workspace Framing**: Every back-office page opens with `<x-page-header>` (breadcrumb, title, contextual subtitle, right-aligned primary/secondary actions).
- **No Nested Cards**: Never place `.card` inside `.card`. Use `.surface-muted`, hairline dividers (`divide-y`), or clean typography spacing inside a card.

---

## 4. Motion & Performance Standards

Derived from `review-animations`, `animation-performance`, `choreograph`, and `emil-design-eng`:

- **Curves**:
  - `--ease-out: cubic-bezier(0.23, 1, 0.32, 1)` — UI entrances, exits, press feedback.
  - `--ease-enter: cubic-bezier(0.22, 1, 0.36, 1)` — Editorial hero and section wave reveals.
  - `--ease-drawer: cubic-bezier(0.32, 0.72, 0, 1)` — Drawers and mobile bottom sheets.
  - Never use `ease-in` on UI interactions or overshoot bounce curves (`cubic-bezier(0.34, 1.56, ...)`).
- **Duration Budgets**:
  - Press feedback: `90–160ms` (`scale(0.985)`).
  - Dropdowns & popovers: `130–180ms` (`origin-top-right`, `scale(0.95)` → `scale(1)`).
  - Modals & drawers: `150–250ms`.
  - Marketing hero/wave choreography: capped `<= 740ms`, wave delays shrinking (`0, 55, 95, 125, 150, 170, 185ms`).
- **GPU-Only Properties**: Animate `transform` and `opacity` only. Never animate `left`, `top`, `width`, `height`, `margin`, `padding`, or `transition: all`. Never mutate CSS custom properties on a parent container during `pointermove`.
- **Accessibility**:
  - Gate hover transforms behind `@media (hover: hover) and (pointer: fine)`.
  - Collapse movement cleanly under `@media (prefers-reduced-motion: reduce)`.
- **Zero-CLS Discipline (`fix-layout-shift`)**:
  - `scrollbar-gutter: stable` on `html`.
  - Explicit `width` & `height` attributes + `aspect-*` wrappers on every image.
  - Never hide KPI numbers behind `countUp` animations that start at `0`.

---

## 5. Craft Floor (Hard Bans)

- No gradient text (`bg-clip-text`).
- No decorative floating blur orbs (`blur-3xl`) or perpetual `animate-float`.
- No generic kicker pills floating above every heading.
- No one-sided thick colored accent bars on rounded cards.
- No emojis as UI icons (use `<x-icon>` Heroicons).
- No `zinc-*` or `sky-*` leftovers; use `slate-*` neutrals + Executive Deep Cobalt (`#1E3A8A` / `blue-*`).
