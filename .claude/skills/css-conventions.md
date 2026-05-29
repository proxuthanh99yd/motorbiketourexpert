# CSS Conventions — Okhub Theme

## Fluid rem System

This theme uses a **viewport-based rem system**, NOT a static `16px` base.

```css
:root { --root-font-size: 1vw; }                              /* 1rem = 1% viewport */
@media screen and (max-width: 639.98px) { --root-font-size: 4.267vw; }  /* Mobile */
@media screen and (min-width: 1920px) { --root-font-size: 17px; }       /* Cap */
html { font-size: var(--root-font-size); }
```

### rem Conversion

| Design | Viewport | 1rem = | Divisor |
|--------|----------|--------|---------|
| Desktop 1600px | 1600px | 16px | **16** |
| Mobile 375px | 375px | ~16px | **16** |

```
rem = figma_px / 16
```

Always **4 decimal places**: `75px / 16 = 4.6875rem`, `83px / 16 = 5.1875rem`

---

## BEM Naming

```css
/* Block */
.section-hero { }
.product { }
.h-products { }              /* h- prefix = home page */
.pl-sidebar { }              /* pl- prefix = product listing */

/* Element: double underscore */
.section-hero__title { }
.product__img-wrapper { }    /* Multi-word with single hyphen */
.banner__content-item { }

/* Modifier: double hyphen */
.product--small { }
.banner__pagination--active { }

/* State: .is- prefix (JS-toggled) */
.banner__content-item.is-active { }
.pl-filter-drawer.is-open { }
.loading { }                 /* Global state class */
```

**Page-specific prefixes:**
- `h-` = home page (e.g. `.h-products`, `.h-events`)
- `pl-` = product listing
- `sp-` = single product
- No prefix = shared/layout components

---

## Forbidden Properties

### NO `gap`
```css
/* WRONG */
.grid { display: flex; gap: 1.25rem; }

/* CORRECT — use margin on children */
.grid { display: flex; }
.grid__item + .grid__item { margin-left: 1.25rem; }
/* Or for grids: */
.grid__item:not(:last-child) { margin-bottom: 1.25rem; }
```

### NO `aspect-ratio`
```css
/* WRONG */
.image { aspect-ratio: 16/9; }

/* CORRECT — explicit dimensions or padding trick */
.image { width: 100%; height: 0; padding-top: 56.25%; position: relative; }
.image img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
/* Or explicit height: */
.image { width: 20rem; height: 11.25rem; }
```

### NO `px` units (except 1px borders)
```css
/* WRONG */
.section { padding: 20px; font-size: 14px; }

/* CORRECT */
.section { padding: 1.25rem; font-size: 0.875rem; }
.section { border: 1px solid #E5E7EB; }  /* 1px OK for borders */
```

---

## Breakpoint

**One breakpoint only:**
```css
/* Default = desktop */
.section-hero__title { font-size: 3.75rem; }

/* Mobile override */
@media screen and (max-width: 639.98px) {
    .section-hero__title { font-size: 1.875rem; }
}
```

Do NOT use other breakpoints (1024px, 768px, 480px).

---

## Hover & Focus States

Hover effects only on desktop — wrap in min-width media query:
```css
@media (min-width: 1024px) {
    .product:hover .product__img {
        opacity: 0;
        visibility: hidden;
    }
    .product:hover .product__video {
        opacity: 1;
        visibility: visible;
    }
}
```

**Standard easing:**
```css
transition: all 400ms cubic-bezier(0.47, 0, 0.01, 1.01);
```

**Focus visible:**
```css
.button:focus-visible {
    outline: 2px solid #FF4601;
    outline-offset: 2px;
}
```

---

## Gradient Overlays

Common pattern for image overlays:
```css
.section::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        180deg,
        rgba(106, 0, 2, 0.00) 40%,
        rgba(106, 0, 2, 0.31) 60%,
        rgba(75, 0, 1, 0.60) 100%
    );
    pointer-events: none;
    z-index: 2;
}
```

---

## Layout Patterns

### Full-width section with contained content
```css
.section-hero {
    width: 100%;
    position: relative;
    overflow: hidden;
}
.section-hero__container {
    max-width: 75rem;
    margin-inline: auto;
}
```

Container max-width = `75rem` (= 1200px at 16px base). Uses `.container` global class or inline.

### Grid for product listings
```css
.h-products__content {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
}
.h-products__content > * {
    margin-bottom: 1.25rem;
}
@media screen and (max-width: 639.98px) {
    .h-products__content {
        grid-template-columns: repeat(2, 1fr);
    }
}
```

**No `gap` in new code — ever.** Existing legacy grids may still use `gap`; do not touch them unless the task is to remove it. For every new grid/flex layout you write, use the `margin` pattern from the "NO `gap`" section above. This rule is non-negotiable for new code.

### Sticky sidebar
```css
.pl-sidebar {
    position: sticky;
    top: 7.63rem;
    align-self: flex-start;
    flex-shrink: 0;
}
```

---

## Typography

### Font families
- **Display/Headers:** `Phudu` (Google Font, Vietnamese support)
- **Body/UI:** `"Open Sans"` (set in global `*` rule) or `"SF Pro Display"`

### Common text styles
```css
/* Hero heading */
font-family: Phudu;
font-size: 3.75rem;
font-weight: 700;
line-height: normal;
text-transform: uppercase;

/* Body text */
font-family: "Open Sans", sans-serif;
font-size: 0.875rem;
font-weight: 400;
line-height: 150%;

/* Always include: */
font-size, font-weight, line-height, letter-spacing (if non-zero)
```

---

## Color Palette

```css
/* Brand */
--primary: #680103;        /* Dark red */
--accent: #F26C59;         /* Coral */

/* Backgrounds */
--bg-light: #F7F4EC;       /* Off-white */
--bg-dark: #1D1D1D;        /* Near black */

/* Text */
--text-dark: #1D1D1D;
--text-gray: #6B7280;

/* Overlay */
rgba(29, 29, 29, 0.8)      /* Dark overlay */
rgba(106, 0, 2, 0.60)      /* Brand overlay */
```

---

## Animation Patterns

### Shimmer loading
```css
@keyframes shimmer {
    100% { transform: translateX(100%); }
}
.loading > *::after {
    background: linear-gradient(90deg,
        rgba(255, 255, 255, 0) 0%,
        rgba(255, 255, 255, 0.2) 20%,
        rgba(255, 255, 255, 0.5) 60%,
        rgba(255, 255, 255, 0) 100%);
    animation: shimmer 5s infinite;
}
```

### Standard timing
```
400ms  — hover/interactive transitions
600ms  — text fade-in
90ms   — stagger delay between items
1500ms — Swiper slide transition
5000ms — Swiper autoplay interval
```
