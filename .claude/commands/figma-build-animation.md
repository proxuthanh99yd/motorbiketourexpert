---
model: claude-opus-4-6
---

# Build Figma Animation

## Overview

Read `PLAN-ANIMATION.md` and build a full section with animations. Reuses the existing pipeline — no separate animation agents — by passing animation context into `component-generator` and verifying the final state with `visual-verifier`.

Maximum parallelism at every step. Report-only verification (no auto-fix).

## Usage

```
/figma-build-animation
/figma-build-animation [page-name] [section-name]
```

If no args → find the most recent `PLAN-ANIMATION.md` in `template-parts/*/`.

---

## Step 0 — Load Plan

Read `template-parts/{pageName}/{sectionName}/PLAN-ANIMATION.md`.

Extract:

-   `pageName`, `sectionName`, `nodeId` (final state)
-   `library` — `gsap` | `css` | `vanilla-js`
-   `trigger` — `scroll` | `hover` | `click` | `load`
-   `sequences` — list of `{ selector, type, properties, duration, stagger }`
-   `gsapConfig` — ScrollTrigger configs (if library is `gsap`)
-   Assets, fonts, text content (same shape as `PLAN.md`)

If `PLAN-ANIMATION.md` is missing → tell the user to run `/figma-plan-animation` first.

If the static `PLAN.md` for the section also exists, load it too — it has the static structure (typography, colors, layout).

---

## Step 1 — Assets + Fonts (parallel)

Same as `/figma-build` Step 1.

Run in parallel:

-   `asset-downloader` agent
-   Font setup (main agent)

---

## Step 2 — Generate Section (single agent, animation-aware)

Spawn **one** `component-generator` per section. The same agent handles static layout + animation initial states + animation script — pass animation context via input. No separate `animation-builder` agent exists or is needed.

```
Agent({
  subagent_type: "component-generator",
  prompt: `Generate animated section.
    Input: {
      "sectionName": "{sectionName}",
      "templateName": "{sectionName}",
      "pageName": "{pageName}",
      "outputPath": "template-parts/{pageName}/{sectionName}/",
      "nodeId": "{nodeId}",          // final-state node from plan
      "hasH1": {true/false from plan},
      "hasAnimation": true,
      "remDivisor": 16,
      "assetPaths": { ...assetMap... },
      "animation": {
        "library": "{gsap|css|vanilla-js}",
        "trigger": "{scroll|hover|click|load}",
        "sequences": [...from plan...],
        "gsapConfig": {...from plan...}
      }
    }

    Animation rules the generator MUST follow:
    - Set CSS initial states (opacity:0, transform, etc.) in styles.css — never in JS (prevents FOUC).
    - Add a final-state class like .is-animated for the end state when needed by the trigger.
    - When library == "gsap": write scripts.js using window.gsap + ScrollTrigger inside gsap.matchMedia.
      Always check window.gsap && window.ScrollTrigger before using. Always return cleanup in matchMedia.
    - When library == "css": write @keyframes + class toggles. Trigger via IntersectionObserver in scripts.js if trigger == "scroll".
    - When library == "vanilla-js": use IntersectionObserver + classList toggles. No GSAP, no CSS keyframes.
    - Mobile: wrap all animation code so it only runs on (min-width: 640px). Mobile shows the final state directly.
    - Always honor @media (prefers-reduced-motion: reduce) — disable transitions/animations.
    - Animate only transform + opacity (GPU). Never animate width/height/top/left.
    - All distances in rem ("5rem" not "80px") in animation values.
  `
})
```

Wait for this to complete before Step 3.

---

## Step 3 — Assemble + WP Setup (parallel)

Same as `/figma-build` Step 3.

-   `page-assembler` agent
-   `wp-content-setup` agent (background)

---

## Step 4 — Verify Final State (report-only)

Spawn one `visual-verifier` against the **final-state** Figma node. Report-only — no auto-fix.

```
Agent({
  subagent_type: "visual-verifier",
  prompt: `Verify final state of animated section.
    Input: {
      "sectionName": "{sectionName}",
      "pageName": "{pageName}",
      "sectionPath": "template-parts/{pageName}/{sectionName}/",
      "nodeId": "{nodeIdFinal}",
      "mode": "report",
      "siteUrl": "http://motorbiketourexpert.local",
      "pageSlug": "{pageSlug}"
    }
    Compare against the FINAL state (animation completed). Ignore initial states — those are JS-applied opacity:0 / transform offsets and won't match Figma until the animation fires.`
})
```

After the verifier returns, do a static animation-code review (main agent, no separate agent):

-   `scripts.js` exists and exports a named init function
-   GSAP path: `window.gsap && window.ScrollTrigger` guard present; `gsap.matchMedia` used; cleanup returned
-   CSS path: `@keyframes` defined; IntersectionObserver toggles a class
-   `@media (prefers-reduced-motion: reduce)` block exists
-   Mobile gate present (`(min-width: 640px)` check or matchMedia)
-   Animated properties are transform + opacity only — flag any width/height/top/left animation

**Do not auto-fix.** Show the report. Ask the user before applying any change.

---

## Step 5 — Report

```markdown
## Animation Build Complete: {sectionName}

### Files Created

template-parts/{pageName}/{sectionName}/
index.php
assets/styles.css # Static + initial states + reduced-motion fallback
assets/scripts.js # Animation code (library: {library})

### Animation Summary

Library: {library}
Trigger: {trigger}
Sequences: {N}
Staggered groups: {N}
Total animated elements: {N}

### Verification (report-only)

PHP syntax: valid
Final-state diff vs Figma: {N} 🔴 / {N} 🟡 / {N} 🟢
Animation code review:

-   prefers-reduced-motion fallback: ✅ / ❌
-   Mobile gated to (min-width: 640px): ✅ / ❌
-   GPU-only properties (transform/opacity): ✅ / ❌

Auto-fix applied: NO (report-only — user must approve fixes)

### WP Setup

ACF Fields: {count}
Media: {count} uploaded

### Warnings

-   {any}

### TODOs

-   {manual items}
```

---

## Rules

1.  **PLAN-ANIMATION.md is the contract** — follow it exactly.
2.  **No animation-specific agents.** `component-generator` handles static + animation; `visual-verifier` handles diff. The plan file is the only animation-specific artifact.
3.  **Initial states in CSS, not JS** — prevents FOUC.
4.  **GSAP already loaded globally** — never re-enqueue, just use `window.gsap`.
5.  **Mobile = no animation** — gate behind `(min-width: 640px)` and show the final state directly.
6.  **Always add `prefers-reduced-motion`** — disable all animations when the user opts out.
7.  **Verify FINAL state** — initial state has JS-applied offsets and will not match Figma.
8.  **Report-only verification.** Do not auto-fix. User approves fixes per `/fix-to-figma`.
9.  **Maximum parallelism** — batch independent work; only block when a downstream step truly needs the upstream output.
