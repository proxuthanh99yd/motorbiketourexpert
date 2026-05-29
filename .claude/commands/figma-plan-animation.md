---
model: claude-opus-4-6
---

# Plan Figma Animation

## Overview

Analyze multiple Figma frames representing animation keyframe states and produce
a detailed animation implementation plan. Frames represent: initial state →
animating → final state. User reviews and approves before building.

## Usage

/figma-plan-animation [frame-url-1] [frame-url-2] [frame-url-3] ...

Copy

Minimum 2 frames required. Maximum recommended: 5 frames.

---

## Instructions

### Step 1 — Parse & Validate URLs

For each URL:

-   Extract `fileKey` and `nodeId` (convert `-` to `:`)
-   Validate: must be `figma.com/design/` or `figma.com/file/`
-   Must have `?node-id=` param
-   Minimum 2 frames → if only 1 URL given, tell user:
    > "Cần ít nhất 2 frames: frame đầu (trạng thái ban đầu) + frame cuối
    > (trạng thái kết thúc). Vui lòng share thêm frame."

Label frames:

-   Frame 1 → `state-initial`
-   Frame 2 → `state-mid` (nếu có)
-   Frame 3+ → `state-final` (frame cuối cùng luôn là final)

---

### Step 2 — Fetch All Frames (parallel)

For each frame, call in parallel:
get_design_context({ fileKey, nodeId })
get_screenshot({ fileKey, nodeId })
get_metadata({ fileKey, nodeId })

Copy

Fetch ALL frames simultaneously — maximum parallelism.

If any frame fetch fails:

-   Retry once
-   If still fails → skip frame, note as WARNING in plan
-   If frame-1 or frame-final fails → STOP, cannot determine animation

---

### Step 3 — Detect Page Name & Section Context

From frame names/metadata:

-   Extract `pageName` (kebab-case)
-   Extract `sectionName` (kebab-case)
-   Check if `template-parts/{pageName}/{sectionName}/` already exists
    → If exists: this is animation-only addition to existing section
    → If not exists: full section build needed

---

### Step 4 — Compare Frames → Detect Animation Intent

Compare `state-initial` vs `state-final` (and mid states if present).

For each element that differs between frames, record:

```yaml
element: ".hero-title"
changes:
  opacity:    0 → 1
  translateY: 40px → 0px
  translateX: 0 → 0          # no change
  scale:      0.9 → 1
  rotate:     0 → 0          # no change
  blur:       4px → 0px      # if applicable
Group elements by:

Simultaneous: animate at same time
Staggered: animate in sequence (detect from Y position order,
or repeated elements like list items/cards)
Independent: animate on different triggers
Stagger detection rules:

Repeated elements (cards, list items, grid items) → always stagger
Stagger delay: calculate from design timing hints or default 0.15s per item
Order: top-to-bottom or left-to-right based on layout
Step 5 — Ask User: Animation Library
Present options:

Copy
Phân tích xong! Detect được {N} animated elements.

Chọn animation library:
[1] CSS @keyframes — nhẹ, no dependency, tốt cho animations đơn giản
[2] GSAP + ScrollTrigger — mạnh, smooth, đã có sẵn trong project ✅ (recommended)
[3] JS thuần IntersectionObserver — no library, tốt cho fade/slide đơn giản

Gợi ý: {recommendation based on complexity}
→ Nếu có stagger + scroll trigger phức tạp: GSAP
→ Nếu chỉ fade/slide đơn giản: CSS hoặc IntersectionObserver
Wait for user response before continuing.

Step 6 — Ask User: Trigger
Copy
Trigger animation khi nào?
[1] Scroll vào viewport (most common)
[2] Hover
[3] Click
[4] Page load (ngay khi load xong)
[5] Auto-detect từ Figma frames

Gợi ý dựa trên design: {recommendation}
Wait for user response before continuing.

Step 7 — Build Animation Plan
From frames analysis + user choices, determine:

A. Section info:

pageName, sectionName, nodeId (from frame-final)
Design dimensions, remDivisor = 16
Viewport: desktop or mobile based on width
B. Animation sequences:

For each animated element:

yaml
Copy
- selector: ".service-card"
  type: "stagger"
  count: {N items}
  initial:
    opacity: 0
    y: 40
    scale: 0.95
  final:
    opacity: 1
    y: 0
    scale: 1
  duration: 0.6
  ease: "power2.out"
  stagger: 0.15
  trigger: scroll-viewport
C. GSAP config (if chosen):

javascript
Copy
// ScrollTrigger config per element group
{
  trigger: ".section-wrapper",
  start: "top 80%",
  end: "bottom 20%",
  toggleActions: "play none none none"
}
D. CSS @keyframes (if chosen):

css
Copy
/* Generated keyframe names */
@keyframes fadeSlideUp { ... }
@keyframes fadeScaleIn { ... }
E. Performance notes:

Use will-change on animated elements
Use transform + opacity only (GPU accelerated)
Avoid animating width, height, top, left
Add prefers-reduced-motion media query
F. Assets + Typography:

Same as /figma-plan — extract from frame-final (final state = design intent)
G. Text content:

Extract from frame-final (final state has full content visible)
Step 8 — Save Plan
Save to template-parts/{pageName}/{sectionName}/PLAN-ANIMATION.md

If section doesn't exist yet → also create full PLAN.md
(static structure) alongside PLAN-ANIMATION.md

Step 9 — Present Plan
markdown
Copy
## Animation Plan: {sectionName}

**Frames analyzed:** {N} ({state-initial} → {state-mid}? → {state-final})
**Library:** {chosen}
**Trigger:** {chosen}
**Animated elements:** {count}

---

### Animation Sequences

| # | Selector | Type | Properties | Duration | Stagger | Trigger |
|---|----------|------|------------|----------|---------|---------|
| 1 | .hero-title | individual | opacity, translateY | 0.6s | — | scroll |
| 2 | .service-card | stagger ×4 | opacity, translateY, scale | 0.6s | 0.15s | scroll |
| 3 | .section-bg | individual | scale | 1.2s | — | page-load |

### GSAP ScrollTrigger Config

| Element | Start | End | Toggle Actions |
|---------|-------|-----|----------------|
| .section-hero | top 80% | bottom 20% | play none none none |
| .service-cards | top 75% | — | play none none none |

### Performance

- will-change: transform, opacity (on animated els)
- GPU-only properties: ✅
- prefers-reduced-motion: ✅ (disable all animations)

### Files to Create

template-parts/{pageName}/{sectionName}/
├── index.php
└── assets/
    ├── styles.css      # Static styles + initial states
    └── scripts.js      # GSAP animation code

---

Ready to build? Run: `/figma-build-animation`
Rules
Minimum 2 frames — cannot plan animation from 1 frame
frame-final = source of truth for static design (layout, colors, typography)
frame-initial = source of truth for animation starting states
Stagger always for repeated elements — cards, list items, grid items
GPU properties only — transform, opacity. Never animate layout properties
GSAP already in project — no need to add dependency, just enqueue section scripts
Mobile: không plan animation cho mobile — chỉ show final state trực tiếp
prefers-reduced-motion: luôn thêm vào plan
DO NOT generate code — plan only
```
