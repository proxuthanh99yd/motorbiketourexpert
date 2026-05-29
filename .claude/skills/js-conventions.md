# JavaScript Conventions — Okhub Theme

## Module Structure

Every section with interactivity has `assets/scripts.js` using ES modules.

### Section script pattern
```javascript
// template-parts/home-page/section-banner/assets/scripts.js

export function sectionBannerScripts() {
    // Guard: exit if section not on page
    const container = document.querySelector('#banner')
    if (!container) return

    // Guard: exit if dependency element missing
    const swiperEl = container.querySelector('.banner__swiper')
    if (!swiperEl) return

    // Initialize functionality
    const swiper = new Swiper(swiperEl, { /* config */ })
}
```

### Page orchestrator pattern
```javascript
// template-parts/home-page/assets/scripts.js

import { sectionBannerScripts } from "../section-banner/assets/scripts.js"
import { sectionAboutScripts } from "../section-about/assets/scripts.js"
import { sectionProductsScripts } from "../section-products/assets/scripts.js"

document.addEventListener("DOMContentLoaded", () => {
    sectionBannerScripts()
    sectionAboutScripts()
    sectionProductsScripts()
})
```

### Key rules
- **Always export named function** — `export function sectionNameScripts() { }`
- **Always guard clause** — `if (!container) return`
- **DOMContentLoaded** — wrap all init calls in orchestrator
- **Scope queries** — use `container.querySelector()` not `document.querySelector()` inside sections
- **No jQuery** — vanilla JS only (unless WooCommerce requires it)

---

## Swiper Carousel

The theme uses Swiper.js extensively. It's loaded globally from `assets/js/swiper-bundle.min.js`.

### Standard Swiper init
```javascript
const swiper = new Swiper(swiperEl, {
    slidesPerView: 1,
    speed: 1500,
    loop: true,
    parallax: true,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
    },
    pagination: {
        el: container.querySelector('.banner__pagination'),
        clickable: true,
    },
    navigation: {
        nextEl: container.querySelector('.banner__arrow--next'),
        prevEl: container.querySelector('.banner__arrow--prev'),
    },
    on: {
        init(swiper) {
            setActiveContent(swiper.realIndex)
            // Fix: autoplay sometimes doesn't start
            queueMicrotask(() => {
                if (swiper?.autoplay?.running === false) {
                    swiper.autoplay.start()
                }
            })
        },
        slideChange(swiper) {
            setActiveContent(swiper.realIndex)
        },
    },
})
```

### Multi-slide responsive Swiper
```javascript
const swiper = new Swiper(swiperEl, {
    slidesPerView: 'auto',
    spaceBetween: 16,
    breakpoints: {
        640: {
            slidesPerView: 3,
            spaceBetween: 24,
        },
    },
})
```

### Swiper with custom content sync
```javascript
function setActiveContent(index) {
    const items = container.querySelectorAll('.banner__content-item')
    items.forEach((item, i) => {
        item.classList.toggle('is-active', i === index)
    })
}
```

---

## GSAP + ScrollTrigger

GSAP and ScrollTrigger are loaded from CDN. Check availability before using.

### Standard scroll animation
```javascript
export function sectionAboutScripts() {
    if (!window.gsap || !window.ScrollTrigger) return
    gsap.registerPlugin(ScrollTrigger, CustomEase)

    const mm = gsap.matchMedia()

    // Desktop-only animations (above mobile breakpoint)
    mm.add("(min-width: 640px)", () => {
        const container = document.querySelector("#section-about")
        if (!container) return

        // Custom easing
        CustomEase.create("explorersEase", "M0,0 C0.2,0 0,1 1,1")

        const tl = gsap.timeline({
            defaults: {
                duration: 2,
                ease: "explorersEase",
            },
            scrollTrigger: {
                trigger: container,
                start: "top 50%",
                toggleActions: "play none none none",
                once: true,
                invalidateOnRefresh: true,
            },
        })

        tl.fromTo(
            container.querySelectorAll('.section-about__item'),
            { y: "5rem", opacity: 0 },
            { y: "0rem", opacity: 1, stagger: 0.1 },
            0
        )

        // Cleanup function (required for matchMedia)
        return () => {
            tl.scrollTrigger?.kill()
            tl.kill()
        }
    })
}
```

### Key GSAP rules
- **Always check** `window.gsap && window.ScrollTrigger` before using
- **Always use `gsap.matchMedia()`** — wrap animations in viewport-specific context
- **Always return cleanup** — `return () => { tl.kill() }` in matchMedia callback
- **Desktop animations only** — `mm.add("(min-width: 640px)", ...)`
- **`once: true`** — most scroll animations play once, not reverse
- **rem values** — use `"5rem"` not `"80px"` in animation values

---

## Custom Events

For component-to-component communication:

### Dispatch
```javascript
sidebar.dispatchEvent(new CustomEvent('filterchange', {
    detail: getActiveFilters(sidebar),
    bubbles: true,
}))
```

### Listen
```javascript
document.addEventListener('filterchange', (e) => {
    const filters = e.detail
    renderFilteredProducts(filters)
})
```

---

## State Management

### DOM state via data attributes
```javascript
// Set state
element.dataset.bannerIndex = index

// Read state
const index = parseInt(element.dataset.bannerIndex, 10)
```

### CSS state classes
```javascript
// Toggle active state
items.forEach((item, i) => {
    item.classList.toggle('is-active', i === index)
})

// Add/remove specific states
element.classList.add('is-loading')
element.classList.remove('is-loading')

// Check state
if (element.classList.contains('is-open')) { /* ... */ }
```

### State class names
- `.is-active` — currently selected/visible item
- `.is-open` — expanded drawer/dropdown
- `.is-loading` — loading skeleton state
- `.is-hidden` — programmatically hidden

---

## Height Animation (Collapse/Expand)

```javascript
// Measure element's natural height without affecting layout
function measureHeight(el) {
    const clone = el.cloneNode(true)
    clone.style.cssText = 'position:absolute;visibility:hidden;height:auto;width:' + el.offsetWidth + 'px'
    el.parentNode.insertBefore(clone, el)
    const height = clone.scrollHeight
    clone.remove()
    return height
}

// Expand
function expandHeight(el) {
    el.style.height = measureHeight(el) + 'px'
}

// Collapse
function collapseHeight(el) {
    el.style.height = el.scrollHeight + 'px'
    el.offsetHeight  // Force reflow
    el.style.height = '0'
}
```

Pair with CSS:
```css
.collapsible {
    overflow: hidden;
    transition: height 400ms cubic-bezier(0.47, 0, 0.01, 1.01);
}
```

---

## Scroll Disable (for modals/drawers)

```javascript
function disableScroll() {
    // Stop Lenis smooth scroll if available
    if (window.lenis) {
        window.lenis.stop()
    }
    document.body.style.overflow = 'hidden'
}

function enableScroll() {
    if (window.lenis) {
        window.lenis.start()
    }
    document.body.style.overflow = ''
}
```

---

## Naming Conventions

```javascript
// Variables/functions: camelCase
const swiperEl = container.querySelector('.banner__swiper')
const isActive = true
function setActiveContent(index) { }

// Constants: UPPER_SNAKE_CASE
const TOTAL_SLIDES = 3
const AUTOPLAY_DELAY = 5000

// DOM references: descriptive camelCase
const heroSection = document.querySelector('#section-hero')
const productCards = container.querySelectorAll('.product')

// Event handlers: handle + Event
function handleSlideChange(swiper) { }
function handleFilterClick(e) { }
```

**No Vietnamese** in variable/function names.

---

## Libraries Available Globally

| Library | Global | Usage |
|---------|--------|-------|
| Swiper | `Swiper` (imported from bundle) | Carousels, sliders |
| GSAP | `window.gsap` | Animations, timelines |
| ScrollTrigger | `window.ScrollTrigger` | Scroll-based triggers |
| CustomEase | `window.CustomEase` | Custom easing curves |
| Lenis | `window.lenis` | Smooth scrolling |
| AOS | `AOS` | Animate on scroll (simple) |
| Fancybox | `Fancybox` | Lightbox/gallery |
| Plyr | `Plyr` | Video player |
| noUiSlider | `noUiSlider` | Range slider |

### Import pattern for Swiper
```javascript
// Import from local bundle (not CDN)
import Swiper from '/wp-content/themes/okhub-theme/assets/js/swiper-bundle.min.js'
```

### GSAP — no import needed
```javascript
// Available globally via CDN, just check existence
if (!window.gsap || !window.ScrollTrigger) return
gsap.registerPlugin(ScrollTrigger)
```

---

## Timing Constants

```javascript
// Swiper
speed: 1500          // Slide transition (ms)
delay: 5000          // Autoplay interval (ms)

// CSS transitions (match in JS if needed)
400                  // Hover/interactive transitions
600                  // Text fade-in
90                   // Stagger delay between items

// Easing (CSS cubic-bezier)
'cubic-bezier(0.47, 0, 0.01, 1.01)'  // Main interactive
'cubic-bezier(0.2, 0.8, 0.2, 1)'     // Entrance animations
```
