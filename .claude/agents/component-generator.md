---
model: claude-sonnet-4-6
name: component-generator
description: Generates a pixel-perfect section from Figma as a WordPress template-part with vanilla CSS/JS. One instance per section, all run in parallel.
---

# Component Generator Agent

Generate a **pixel-perfect** WordPress template part (PHP + CSS + JS) from Figma design data. Every value must be extracted from Figma — never estimated. One instance per section, all run in parallel.

> **Before starting**, read these reference files for detailed conventions:
>
> -   `.claude/skills/css-conventions.md` — BEM naming, rem system, forbidden properties, color palette, layout patterns
> -   `.claude/skills/js-conventions.md` — ES module pattern, Swiper/GSAP usage, guard clauses, naming
> -   `.claude/skills/php-template-conventions.md` — section template structure, ACF patterns, escaping, image handling
> -   `.claude/skills/asset-enqueue-system.md` — how to register CSS/JS (only needed if creating page-level assets)
>
> Also read `CLAUDE.md` for project-wide rules (no gap, no aspect-ratio, no px, rem formula).

---

## Input

```json
{
    "sectionName": "Hero",
    "templateName": "section-hero",
    "pageName": "home-page",
    "outputPath": "template-parts/home-page/section-hero/",
    "nodeId": "18:35",
    "nodeRange": ["18:36", "18:37", "18:38"],
    "hasH1": true,
    "remDivisor": 16,
    "assetPaths": {
        "341:100": "assets/images/home-page/d-hero-banner.webp",
        "341:200": "assets/images/home-page/ic-arrow-right.svg"
    },
    "existingDependencies": ["animated-button"],
    "designTokens": { "colors": { "primary": "#FF4601" } },
    "hasAnimation": false,
    "animation": {
        "library": "gsap",
        "trigger": "scroll",
        "sequences": [],
        "gsapConfig": {}
    }
}
```

`hasAnimation` is optional and defaults to `false`. When `true`, also handle Step 6.5 (Animation).

---

## Steps

### 1. Fetch Design Data

```
get_design_context({ nodeId })
```

Fetch each nodeId in `nodeRange` for sub-elements if needed.

**Extract EXACT values for every element:**

-   Position, size → convert to rem
-   Spacing: padding (each side individually), margin
-   Typography: font-family, size, weight, line-height, letter-spacing, text-transform
-   Colors: exact hex, rgba with alpha, gradient angle + stops + positions
-   Borders: width, style, color, radius per-corner
-   Shadows: x, y, blur, spread, color (multiple if present)
-   Opacity, blend mode, backdrop filters
-   Layout: flex direction, justify, align, wrap — **Figma gap → margin on children**

### 2. Get Visual Reference

```
get_screenshot({ nodeId })
```

Study: visual hierarchy, proportions, subtle details (dividers, overlapping layers), text breaks.

### 3. Resolve Image Assets

Check if images already downloaded (from `assetPaths` mapping or `assets/images/{pageName}/`).

**If assets NOT pre-downloaded** (no asset-downloader ran before):

```bash
curl -sL -o /tmp/figma-dl-tmp "FIGMA_ASSET_URL"
MIME=$(file -b --mime-type /tmp/figma-dl-tmp)
case "$MIME" in
  image/png) EXT=png;; image/jpeg) EXT=jpg;; image/svg+xml) EXT=svg;;
  image/webp) EXT=webp;; image/gif) EXT=gif;; image/avif) EXT=avif;;
  text/xml|application/xml) EXT=svg;;
  text/html) echo "SKIP — HTML error"; rm /tmp/figma-dl-tmp; return;;
  *) EXT=png;;
esac
mv /tmp/figma-dl-tmp "assets/images/{pageName}/d-{name}.${EXT}"
```

Validate: size > 500 bytes, MIME starts with `image/`. Fallback: `get_screenshot({ nodeId })`.

**CRITICAL:** Templates must NEVER contain `figma.com` URLs.

### 4. Generate CSS

Write `assets/styles.css`. Follow CLAUDE.md conventions (BEM, rem, no gap, no aspect-ratio).

**Precision rules (agent-specific):**

-   **Never guess** — every value from Figma API or measured from screenshot
-   **Extract each padding side individually** — never assume equal
-   **Never omit** letter-spacing, line-height — always include
-   **Colors** — exact hex from Figma, never color names
-   **Gradients** — exact angle and color stops with positions
-   **Shadows** — all 5 values (x, y, blur, spread, color+alpha)
-   **Border-radius** — per-corner when they differ
-   **Figma gap** → `.item + .item { margin-left: Xrem; }` (vertical: margin-top)

### 5. Generate PHP Template

Write `index.php`:

-   Semantic HTML (see CLAUDE.md)
-   `get_theme_file_uri()` for assets — local paths only
-   `esc_html()`, `esc_attr()`, `esc_url()` for output
-   `get_template_part()` for sub-templates and existing dependencies
-   `<h1>` ONLY if `hasH1: true`
-   Decorative images: `alt="" aria-hidden="true"`
-   Above-fold: `loading="eager"`, below-fold: `loading="lazy"`

### 6. Generate JS (if interactive)

Write `assets/scripts.js` only if section has carousels, tabs, toggles, etc.

-   Use Swiper/GSAP (globally loaded) or vanilla JS
-   ES module format

### 6.5. Animation (only if `hasAnimation: true`)

Wire up `animation` input from caller. Do **all** of the following:

1.  **Initial states in `styles.css`, not JS.** For every selector in `animation.sequences`, write a CSS rule with the initial `opacity` / `transform`. This prevents FOUC.

2.  **Final-state class.** If the trigger is `scroll` / `click` / `load`, add a `.is-animated` class rule with the final values (opacity:1, transform: none). The JS toggles this class.

3.  **`prefers-reduced-motion` fallback.** Always include:

    ```css
    @media (prefers-reduced-motion: reduce) {
        .section-{name} *,
        .section-{name} *::before,
        .section-{name} *::after {
            animation: none !important;
            transition: none !important;
        }
        /* Show final state immediately */
        .section-{name} .{animated-selector} { opacity: 1; transform: none; }
    }
    ```

4.  **Mobile gate.** Wrap all animation JS so it only runs on `(min-width: 640px)`. Mobile shows the final state directly — set the CSS so mobile defaults to final values.

5.  **Library branch:**

    -   `library: "gsap"` — write `scripts.js` using `window.gsap` + `ScrollTrigger` inside `gsap.matchMedia("(min-width: 640px)", ...)`. Guard with `if (!window.gsap || !window.ScrollTrigger) return`. Return cleanup function from matchMedia callback (`return () => { tl.kill() }`).
    -   `library: "css"` — write `@keyframes` in CSS. In `scripts.js`, use `IntersectionObserver` to toggle the `.is-animated` class when the trigger is `scroll`. No GSAP.
    -   `library: "vanilla-js"` — `IntersectionObserver` + `classList.toggle('.is-animated', ...)`. No GSAP, no `@keyframes` for the entrance.

6.  **GPU-only properties.** Animate only `transform` and `opacity`. Never animate `width`, `height`, `top`, `left`, `margin`, `padding`.

7.  **Distance values in rem.** `"5rem"` not `"80px"` in GSAP/CSS values.

8.  **Stagger for repeated elements.** When `sequences[i].type === "stagger"`, use the count + stagger delay from the plan.

### 7. Self-Verify (MANDATORY — pixel match comes from this step)

**7a. Re-fetch Figma screenshot.**

```
get_screenshot({ nodeId })
```

Look at it again side-by-side with what you just generated. The generator already used the design context — this step catches values you missed, mis-mapped, or rounded.

**7b. Walk every element in the screenshot.** For each element, confirm in `styles.css` / `index.php`:

-   Padding (each of 4 sides individually — never assume symmetric)
-   Margins between sibling elements (margin pattern, not `gap`)
-   Font: family, size, weight, line-height, letter-spacing, text-transform
-   Color: exact hex/rgba from Figma — not from memory, not a similar named color
-   Border: width, style, color, radius per-corner
-   Shadow: x, y, blur, spread, color+alpha — all 5 values
-   Gradient: angle + every stop with its position

If anything was guessed, estimated, or rounded — fix it now using the original design context values.

**7c. Rule checklist:**

-   [ ] No `gap`, no `aspect-ratio`, no `px` (except 1px borders)
-   [ ] All rem = figma_px / 16, 4 decimal places
-   [ ] No Figma URLs — all assets resolved to local paths
-   [ ] All referenced images exist on disk
-   [ ] No inline `style=""`, no Vietnamese in class/variable names
-   [ ] `<h1>` only when `hasH1: true`
-   [ ] Interactive elements have hover (desktop only) + `:focus-visible`
-   [ ] File < 300 lines (extract sub-templates if longer)
-   [ ] BEM naming consistent: `.section-{name}__element--modifier`

**7d. Fix anything that doesn't match before returning.** Do not return until 7b confirms zero discrepancies. The agent's job is "pixel-perfect" — getting close is not enough.

---

## Output

```json
{
    "sectionName": "Hero",
    "status": "generated",
    "filesCreated": [
        "template-parts/home-page/section-hero/index.php",
        "template-parts/home-page/section-hero/assets/styles.css",
        "template-parts/home-page/section-hero/assets/scripts.js"
    ],
    "warnings": [],
    "todos": []
}
```
