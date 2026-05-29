# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**Flatsome Child theme** cho site `motorbiketourexpert.local` (Motorbike Tour Expert — tour đặt motorbike tại Vietnam). Parent theme: **Flatsome** (UX Themes). WooCommerce kích hoạt cho một số phần.

Không có build step, bundler, test runner, hay package manager — đây là theme WordPress thuần PHP/CSS/JS. Dev qua **LocalWP** (`motorbiketourexpert.local`), reload browser khi sửa file.

## Dev workflow

| Việc | Cách làm |
|------|----------|
| Run site | LocalWP → start site `motorbiketourexpert` → mở `http://motorbiketourexpert.local` |
| Apply CSS/JS change | Save file → hard reload browser (asset version bump trong `functions.php` `wp_enqueue_*` calls nếu cần bust cache) |
| WP admin | `http://motorbiketourexpert.local/wp-admin` — login với account ACF/MCP |
| MCP WordPress | Configured trong `.mcp.json` → `my-site-*` tools target site qua REST |
| MCP Figma | Configured trong `.mcp.json` → connect Figma desktop app local server (port 3845) |

Không có lint/test commands. Verify bằng cách load page trong browser, check console, kiểm tra với screen 1600px + 375px.

## Big-picture architecture

Codebase có **2 pattern song song** đang tồn tại — biết khi nào áp dụng cái nào:

### A. Legacy flat-file pages (phần lớn codebase)

Cho mọi template hiện có (customhome, tour-price, gallery, archive-*, single-*, etc.):

- **1 file PHP duy nhất** ở root với `Template Name:` header (vd `customhome.php` 7615 dòng, `single-tour-guide.php` 170KB)
- **1 file CSS** ở `assets/css/{name}.css` (vd `customHomepage.css` 131KB, `tourDetail.css` 42KB)
- **1 file JS** ở `assets/js/{name}.js`
- **Enqueue conditional** trong `functions.php` `add_custom_scripts_and_styles()` qua `is_page('slug')` / `is_page_template('{name}.php')` / `is_singular('cpt')`
- **Shared snippets** dùng `get_template_part()` trỏ vào flat file ở `template-parts/{name}.php` (vd `item_tour.php`, `item_blog.php`) hoặc `content-*.php` ở root

Khi sửa page hiện có → bám pattern này, đừng restructure thành section-based.

### B. Figma-pipeline section pages (cho code mới)

Cho page mới build qua `/figma-build`:

```
template-parts/{page}/
├── PLAN.md                       # /figma-plan output
├── index.php                     # orchestrator dùng get_template_part()
├── assets/styles.css             # @import section styles
├── assets/scripts.js             # import section scripts
├── section-{name}/
│   ├── index.php
│   ├── DIFF.md | VERIFIED.md     # state markers từ visual-verifier
│   └── assets/{styles.css,scripts.js}
└── ...
page-{page}.php                   # Template Name header, get_template_part('template-parts/{page}/index')
```

Chi tiết pipeline + agents/commands → `.claude/README.md`.

### Cross-cutting

- **Custom Post Types** (đăng ký trong `functions.php` `cptui_register_my_cpts()`): `tour-guide`, `motor`, `faq`, `agent`, `amazing-destination`, `souvernir`, `manager_tour`. Slug rewrites khác name (`tour-guide` → `motorbike-tours-vietnam`, `agent` → `agent`).
- **Taxonomies** (cùng file): `tour_time`, `tour_year`, `real_location`, `number-day`, `our-tour`, `tour_avaiable`, `tour_level`, `popular`, `suitable_type`, `souvernir-category`, `discover`, `trail`, `experience`, `category` (gắn vào faq). 17 cái — đừng tạo thêm trùng nghĩa.
- **REST API**: namespace `okhub/v1` — endpoints `/gettour`, `/getcontent`, `/available_tours` (định nghĩa trong `functions.php` quanh dòng 3557+). Ngoài ra có `vb_filter_posts` AJAX action (`custom-function.php`) cho filter-by-taxonomy.
- **Bootstrapping**: `functions.php` `require_once`: `custom-function.php` (AJAX filter), `custom-destination.php`, `custom-searchtour.php`.
- **Header/Footer**: `header.php` (53KB) và `footer.php` (31KB) ở root. `header copy.php` là file backup — đừng edit.

## CRITICAL Rules (áp dụng cho code mới, không refactor legacy)

### CSS Constraints

- **NO `gap`** — dùng `margin` trên children. Pattern: `.item + .item { margin-left: Xrem; }`
- **NO `aspect-ratio`** — dùng explicit `width`/`height` hoặc `padding-top` % trick
- **NO `px` units** — chỉ `rem` (ngoại trừ `1px` cho borders)
- **rem formula**: `rem = figma_px / 16` (giữ 4 chữ số thập phân). Fluid vw system: `1rem = 1vw`, cap 1920px (~17px), mobile 375px (~16px)
- **BEM**: `.section-{name}__element--modifier`
- **Scoped CSS** cho section pattern; legacy giữ nguyên file-per-page

> ⚠️ Legacy CSS (customHomepage.css, etc.) dùng `px` rộng rãi — KHÔNG mass-convert. Chỉ áp dụng rule này khi viết section/component mới.

### Image Handling

- **LUÔN** dùng `wp_get_attachment_image($id, $size, false, $attrs)` — KHÔNG build `<img>` tag thủ công cho attachment
- Static images: `get_theme_file_uri('/assets/image/{file}')` — prefix: `d-` desktop, `m-` mobile, `ic-` icon
- KHÔNG hardcode URL hay dùng `figma.com/api/mcp/asset/...` URL (hết hạn) — download về `assets/image/{page}/` trước

### ACF

- **Link field**: khi cần text + URL (button, CTA) → 1 ACF Link field duy nhất (trả `['title', 'url', 'target']`). KHÔNG tách 2 field.
- **KHÔNG tạo ACF/CPT bằng code mới**: không `acf_add_local_field_group()`, không `acf_add_options_page()`. Dùng MCP `mcp__wordpress__my-site-register-acf-field-group` (existing CPTs trong `functions.php` là legacy — giữ nguyên, không port).

### WordPress data operations — chỉ qua MCP

Mọi thao tác create/update/delete WP data (post, page, term, media, ACF, menu, options) → dùng `mcp__wordpress__my-site-*` tools. **KHÔNG** dùng WP-CLI, curl REST, hay SQL trực tiếp.

### PHP

- `snake_case`, prefix `okhub_` hoặc `cosplay_` cho function mới
- `get_template_part()` thay vì `include`/`require`
- `get_theme_file_uri()` / `get_theme_file_path()` — không hardcode paths
- Escape: `esc_html()`, `esc_attr()`, `esc_url()`
- **500-line max** cho file mới (legacy violations OK, đừng tự refactor)

### JavaScript

- Vanilla JS, ES Modules (`type="module"` qua `script_loader_tag` filter cho code mới)
- KHÔNG jQuery cho code mới (WooCommerce + legacy admin handlers vẫn được)
- Libs có sẵn: Swiper, GSAP + ScrollTrigger, AOS, Lenis, Plyr, Fancybox, noUiSlider

### Responsive

- Desktop-first. Breakpoint **duy nhất**: `@media screen and (max-width: 639.98px) { }`
- `IS_MOBILE` constant nếu cần server-side branch (header/footer variants)

### Accessibility

- 1 `<h1>` per page, heading h2 → h3 → h4 tuần tự
- `<button>` cho actions, `<a>` cho navigation
- `:focus-visible` cho interactive elements

## Claude tooling

### Slash commands (`.claude/commands/`)

| Command | Mục đích |
|---------|---------|
| `/figma-plan <url>` | Phân tích Figma node → ghi `template-parts/{page}/PLAN.md`. Không gen code. |
| `/figma-build [page]` | Đọc PLAN → spawn agents → verifier ghi `DIFF.md` (report-only) |
| `/figma-fix-all [page]` | Apply tất cả `DIFF.md` pending (confirm gate, parallel) |
| `/fix-to-figma <section>` | Fix 1 section (auto-lookup PLAN + DIFF) |
| `/figma-regen <section>` | Wipe + rebuild 1 section từ Figma |
| `/figma-plan-animation` / `/figma-build-animation` | Plan/build animation theo keyframe |
| `/wp-setup [page]` | Tạo WP page + register ACF group + upload media + add menu (idempotent, qua MCP) |
| `/audit-section <hint>` | Read-only quality audit (BEM, rem, a11y) |
| `/scan-to-vault [name]` | Update `docs/vault/` |

Workflow chuẩn: `/figma-plan` → review PLAN.md → `/figma-build` → review `DIFF.md` per section → `/figma-fix-all` (bulk) hoặc `/fix-to-figma` (per-section).

**State markers per section** (trong `template-parts/{page}/{section}/`):
- `DIFF.md` — verifier ghi, có mismatch chưa fix
- `VERIFIED.md` — code khớp Figma tại timestamp đó
- Section clean = có `VERIFIED.md`, không có `DIFF.md`

Verifier `mode: "fix"` chỉ được gọi bởi `/figma-fix-all` (sau confirm) hoặc `/fix-to-figma` (user explicit). Không auto-fix.

### Agents (`.claude/agents/`)

| Agent | Vai trò | Parallel |
|-------|---------|----------|
| `asset-downloader` | Download Figma assets → `assets/image/{page}/`, detect format | 1× |
| `component-generator` | Gen 1 section (PHP + CSS + JS, + animation nếu có) | 1 / section |
| `page-assembler` | Orchestrator, enqueue, page template, verify H1 | 1× |
| `wp-content-setup` | Tạo WP page + ACF + media + menu qua MCP | 1× (bg) |
| `visual-verifier` | Diff code vs Figma → DIFF.md (report) hoặc apply (fix) | 1 / section |

Agents đọc `.claude/skills/*.md` trước khi run (css/js/php conventions, asset enqueue).

### Skills reference (`.claude/skills/`)

- `css-conventions.md` — fluid rem, forbidden props, BEM
- `js-conventions.md` — ES module patterns, Swiper/GSAP usage
- `php-template-conventions.md` — section structure, ACF, escaping, image
- `asset-enqueue-system.md` — module script setup, conditional enqueue

Chi tiết pipeline đầy đủ: `.claude/README.md`.

## Vault auto-update (`docs/vault/`)

**Bắt buộc** sau khi hoàn thành 1 task (feature, bugfix, refactor có thay đổi file thực sự):

1. Thêm entry mới lên đầu `docs/vault/changelog.md`:
   ```
   ### YYYY-MM-DD — <task summary>
   - **Files:** `path/changed.php`
   - **Type:** feat | fix | refactor | docs | chore
   - **Note:** mô tả ngắn
   ```
2. Update `docs/vault/project-snapshot.md` section `## Trạng thái gần nhất` (timestamp, task, files, branch).
3. Nếu là feature mới → tạo `docs/vault/features/<name>.md`.

KHÔNG trigger khi: chỉ đọc code, brainstorm, task bị huỷ. Có thể chạy `/scan-to-vault` để batch update.

## Quick reference

- **Theme root**: `wp-content/themes/flatsome-child/` (child of `flatsome`)
- **MCP config**: `.mcp.json` (Figma localhost:3845, WordPress site qua npx remote)
- **Assets**: `assets/{css,js,image,font}/` flat layout (legacy); `assets/image/{page}/` cho Figma-pipeline pages
- **Page templates** (`Template Name:` header): xem `*.php` ở root — `customhome.php` (Custom Homepage), `tour-price.php`, `gallery.php`, `tour-callendar.php`, `tour-guide.php`, `homepage.php`, `about.php`, `booktour.php`, `contactUs.php`, `condition.php`, `faq.php`, `thankyou.php`, etc.
- **CPT archive/single**: `archive-{cpt}.php`, `single-{cpt}.php`, `taxonomy-{tax}.php` theo WP hierarchy
- **REST namespace**: `okhub/v1` (functions.php)
- **AJAX action**: `vb_filter_posts` (custom-function.php)
- **Commit style** (từ user global): `feat: …` / `fix: …` / `refactor: …`, commit từng bước riêng, không gộp

Vietnamese comments OK throughout.
