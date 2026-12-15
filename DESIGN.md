---
name: PeptideSupport
description: Nocturnal Obsidian Violet visual system for peptidesupport.net
colors:
  obsidian: "#07060b"
  obsidian-recessed: "#0b0a12"
  surface: "#110f1a"
  surface-elevated: "#171426"
  ink-primary: "#ffffff"
  ink-secondary: "#a9a3bd"
  ink-muted: "#8c86a3"
  violet-primary: "#6232d8"
  violet-hover: "#7746ee"
  lavender-signal: "#b89cff"
  emerald-live: "#34d399"
  crimson-risk: "#f87171"
typography:
  display:
    fontFamily: "Vend Sans, Helvetica Neue, Arial, sans-serif"
    fontSize: "4.125rem"
    fontWeight: 600
    lineHeight: 1.04
    letterSpacing: "-0.036em"
  body:
    fontFamily: "Vend Sans, Helvetica Neue, Arial, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.55
  mono:
    fontFamily: "Azeret Mono, monospace"
    fontSize: "0.8125rem"
    fontWeight: 500
    lineHeight: 1.4
rounded:
  sm: "10px"
  md: "16px"
  lg: "24px"
  pill: "999px"
spacing:
  gutter: "clamp(18px, 4.5vw, 56px)"
  section-desktop: "112px"
components:
  button-primary:
    backgroundColor: "{colors.violet-primary}"
    textColor: "{colors.ink-primary}"
    rounded: "{rounded.pill}"
    padding: "0 24px"
    height: "48px"
  button-primary-hover:
    backgroundColor: "{colors.violet-hover}"
  button-contrast:
    backgroundColor: "{colors.ink-primary}"
    textColor: "{colors.obsidian}"
    rounded: "{rounded.pill}"
    padding: "0 20px"
    height: "40px"
  card-surface:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink-primary}"
    rounded: "{rounded.lg}"
    padding: "28px 24px"
---

# Design System: PeptideSupport

## Overview

**Creative North Star: "Obsidian Violet Precision"**

Nocturnal bio-instrumentation inspired by and elevated above `obsidianadsteam.co`. Pitch obsidian canvases anchor electric royal-violet actions and luminous lavender telemetry, paired with seamless 3D smoked-obsidian plates (`assets/plates/prism-plate.png`, `vial-routing.png`, `guardrail-shield.png`) and live 60fps orbital optics.

**Key Characteristics:**
- Deep obsidian ground with subtle tonal elevation and hairline dividers
- Self-hosted `Vend Sans` display paired with tabular `Azeret Mono` telemetry
- Seamless 3D smoked-glass plates blended into pitch black without visible edges

## Colors

Restrained pitch-obsidian neutrals driven by saturated royal-violet actions and lavender signal accents.

### Primary
- **Royal Violet** (`#6232d8`): Primary pill CTAs, active check marks, and diff toggle switches.
- **Lavender Signal** (`#b89cff`): Lead KPI figures (`47s`), active nav dot, progress trace, and hover borders.

### Neutral
- **Pitch Obsidian** (`#07060b`): Primary page canvas (`--bg`).
- **Smoked Surface** (`#110f1a`): Cards, navigation capsule, pricing tiers, and live console.
- **Pure Ink / Silver Slate** (`#ffffff` / `#a9a3bd`): Display copy and body text meeting WCAG AA contrast.

## Typography

**Display & Body:** `Vend Sans` (self-hosted variable WOFF2) for crisp modern grotesk authority.
**Telemetry & Metrics:** `Azeret Mono` (self-hosted variable WOFF2) with `tabular-nums` for KPIs, pricing, and ticket streams.

## Layout

Centered `1320px` max container with fluid gutters (`clamp(18px, 4.5vw, 56px)`), asymmetric hero split, sticky compliance split, desktop scroll-pinned 14-day timeline (`255vh`), 5-column channels panel, and 3-column pricing grid. Breakpoints at `640px`, `960px`, and `1080px`.

## Elevation & Depth

Tonal layering (`#07060b` → `#0b0a12` → `#110f1a` → `#171426`) with subtle radial cursor spotlights and offset deep shadows (`0 24px 56px rgba(0,0,0,0.72)` on floating console; `0 10px 30px -6px rgba(98,50,216,0.65)` on primary pill CTA).

## Shapes

Capsule pills (`999px`) for buttons, nav rail, and status tags; `16px`–`24px` radii for major architectural panels; crisp `1px` hairlines (`rgba(255,255,255,0.09)`).

## Components

- **Primary Violet Pill**: Solid `#6232d8` fill, crisp white text, soft offset violet glow, `#7746ee` hover, `2px` lavender focus ring.
- **Contrast White Pill**: Solid `#ffffff` fill with `#09080f` text for header audit CTA.
- **Live Inbound Console**: Floating `#100e1a` card (`24px` offset shadow, `rgba(184,156,255,0.24)` edge), emerald status dot, monospace stream, interactive progress pills, and animated SVG wave.

## Do's and Don'ts

### Do:
- **Do** blend 3D dark-ground plates with `mix-blend-mode: lighten` and radial fade masks so zero box seam appears on `#07060b`.
- **Do** keep `Azeret Mono` strictly for data, timestamps, batch IDs, KPIs, and pricing.

### Don't:
- **Don't** place eyebrow kickers above section headlines or one-sided accent bars on rounded containers.
- **Don't** replace `Vend Sans` or `Azeret Mono` with Inter, Roboto, or system stacks.
