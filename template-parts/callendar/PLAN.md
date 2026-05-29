## Plan: Calendar Page — Layout Redesign

**Figma:** https://www.figma.com/design/Jl9g4aUpZCTvj22vS6shZZ/Motorbike-Tour-Expert?node-id=6233-60914&m=dev
**Scope:** Legacy page modification (NOT section-based — modify existing files)
**Design:** 1600×2482px | rem divisor: 16 | Viewport: desktop
**Content area:** 1400px (87.5rem) centered, padding 100px (6.25rem) mỗi bên
**Screenshot:** Xem Figma node `6233:60914`

---

### Tổng quan thay đổi

| Hiện tại | Figma mới |
|----------|-----------|
| Year tabs (header) + Month dot-timeline | "EVENT TOURS" heading + Month pill tabs (Jan-Dec) |
| Per-month Swiper carousel (3 cards/slide) | 4-column grid (16 cards/page) |
| Month name + year hiển thị dọc mỗi row | Clean grid, không có month labels per row |
| Không có pagination | Numbered pagination [1][2][3][...][N] |
| Year filter bằng JS click | Year filter bằng `?yr=YYYY` URL param |

### URL Routing

- `/callendar` → year = năm hiện tại, month = tháng hiện tại (active tab)
- `/callendar?yr=2025` → year = 2025, month = January (active tab mặc định)
- Month filter: client-side JS toggle (không reload page)
- **KHÔNG dùng `?year=`** — đây là WP reserved query var, gây 404

### Files cần sửa

| File | Thay đổi |
|------|----------|
| `tour-callendar.php` | Restructure HTML: bỏ Swiper + dot-timeline, thay bằng grid + month tabs + pagination |
| `assets/css/tourCallendar.css` | Viết lại styles cho grid layout, card mới, tabs, pagination |
| `assets/js/tourCallendar.js` | Month tab filter + client-side pagination |

**KHÔNG tạo file mới** — bám legacy flat-file pattern.

---

### Component Breakdown

| # | Component | Node ID | Description | Repeated |
|---|-----------|---------|-------------|----------|
| 1 | heading-bar | (top of 6233:60914) | "EVENT TOURS" + month tabs row | — |
| 2 | month-tab | (within heading) | Pill button: Jan-Dec, border, active state | ×12 |
| 3 | tour-card | 6233:59804 | Card 332×508px, border 1px #C5C5C5 | ×16/page |
| 4 | pagination | 6233:61583 | Numbered page squares 40×40px | — |

### 1. Heading Bar

- Layout: flex, items-center, justify-between
- Left: "EVENT TOURS" — section title (existing `.section-title` class)
- Right: 12 month tabs trong 1 row, flex wrap
- Border-bottom: 1px solid #C5C5C5
- Padding bottom: 2.31rem (giữ nguyên từ hiện tại)

### 2. Month Tab

- Kích thước: auto width, border 1px solid #262626
- Padding: 0.5rem 0.625rem (8px 10px)
- Font: Trip Sans Bold, 14px (0.875rem), weight 800, line-height 1.2
- Default: bg white, text #262626
- Active: bg #262626, text white
- Cursor: pointer

### 3. Tour Card (332×508px = 20.75rem × 31.75rem)

**Figma node:** `6233:59804`
**Figma URL:** https://www.figma.com/design/Jl9g4aUpZCTvj22vS6shZZ/Motorbike-Tour-Expert?node-id=6233-59804

Card chỉ dùng ở page này — KHÔNG extract thành shared component.

#### Card anatomy (top → bottom):

**A. Image area** (332×239px = 20.75rem × 14.9375rem)
- Container: position relative, overflow hidden
- Image: object-fit cover, full width/height
- Tags overlay (top-left, position absolute, stacked vertically):
  - **SOLD OUT tag** (nếu slot=0): bg #F96515, text white, padding 0.5rem, full width
  - **Duration tag**: bg white, flex, calendar icon 20×20px + text "5 Days/4 Nights"
    - Font: Trip Sans Bold, 14px, #262626
  - **SOLD OUT tag dark** (nếu cần): bg #692A09
  - **Start date tag** (nếu có): bg #F96515, calendar icon + date text white

**B. Info area** (padding 1rem left/right, 1rem top)
- **Price line**: flex, items-center
  - "From" — Trip Sans Medium, 16px, #6A6A6A, tracking 0.2px
  - "$XXX USD" — Trip Sans Bold, 20px, #F96515
- **Separator** — 1px solid #C5C5C5, margin 0.75rem 0
- **Tour name row**: flex, items-center
  - Motorbike icon (40×40px = 2.5rem) — existing icon
  - Tour title — Trip Sans Bold, 20px, #262626, line-height 1.2
- **Separator** — 1px solid #C5C5C5
- **Details list** (vertical stack, 0.5rem between items):
  - Each row: icon 16×16px + label (Regular #454545) + value (Bold #1D1D1D), 14px, tracking 0.14px
  - Row 1: Duration icon + "Duration:" + "7 days / 6 nights"
  - Row 2: Location icon + "Destination:" + "Hanoi - Ho Chi Minh"
  - Row 3: Road icon + "Tour Level:" + "More offroad (>45%)"
  - Row 4: Calendar icon + "Start date:" + "Jan 21, 2024" — **text #F96515**
  - Row 5: Calendar icon + "Finish date:" + "Jan 23, 2024" — **text #F96515**
  - Row 6: Location icon + "Destination:" + "Hanoi - Ho Chi Minh"

**C. Bottom bar** (border-top 1px solid #C5C5C5)
- Flex, 2 parts:
  - Left: slot status button, flex-1, height 3rem (48px), centered text
    - Font: Trip Sans Bold, 14px, #262626
    - Text: "1 SLOT LEFT" / "SOLD OUT" / "NOT AVAILABLE"
  - Right: eye icon button, 3rem × 3rem (48px), border-left 1px #C5C5C5
    - Eye SVG icon 21×21px centered

### 4. Tour Grid Layout

- Container: max-width 87.5rem (1400px), centered
- Grid: 4 columns
- Card width: 20.75rem (332px)
- Horizontal spacing: 1.5rem (24px) — dùng margin-left trên card 2,3,4 (NO gap)
- Vertical spacing: 2.5rem (40px) — margin-top trên row 2+
- 16 cards per page (4 columns × 4 rows)

### 5. Pagination

**Figma node:** `6233:61583`
- Centered, flex row
- Each item: 2.5rem × 2.5rem (40px)
- Active page: bg #222222, text white
- Inactive page: bg transparent, text #262626
- Font: Trip Sans Medium, 14px, weight 700, tracking 0.14px
- Ellipsis item: "..." same size

---

### Typography (8 unique styles)

| # | Figma | CSS | Used in |
|---|-------|-----|---------|
| 1 | 14px / 800 / 1.2 | `font-size: 0.875rem; font-weight: 800; line-height: 1.2; font-family: "Trip Sans", sans-serif;` | Month tabs, SOLD OUT tag, slot button, duration tag |
| 2 | 16px / 500 / 1.2 / ls 0.2px | `font-size: 1rem; font-weight: 500; line-height: 1.2; letter-spacing: 0.0125rem;` | Price "From" label |
| 3 | 20px / 700 / 1.2 | `font-size: 1.25rem; font-weight: 700; line-height: 1.2;` | Price amount, Tour title |
| 4 | 14px / 400 / 1.2 / ls 1px | `font-size: 0.875rem; font-weight: 400; line-height: 1.2; letter-spacing: 0.0625rem;` | Detail labels ("Duration:", "Destination:") |
| 5 | 14px / 800 / 1.2 / ls 1px | `font-size: 0.875rem; font-weight: 800; line-height: 1.2; letter-spacing: 0.0625rem;` | Detail values ("7 days / 6 nights") |
| 6 | 14px / 700 / 1.2 / ls 1px | `font-size: 0.875rem; font-weight: 700; line-height: 1.2; letter-spacing: 0.0625rem;` | Pagination numbers |

### Colors

| Token | Hex | Usage |
|-------|-----|-------|
| Orange/orange-500 | #F96515 | Price, SOLD OUT tag, start/finish date text, date tag bg |
| GREYSCALE/80 | #262626 | Tour title, tab default text, card text |
| GREYSCALE/50 | #454545 | Detail labels |
| GREYSCALE/90 | #1D1D1D | Detail values |
| GREYSCALE/40 | #6A6A6A | "From" label |
| GREYSCALE/10 | #C5C5C5 | Card border, separator lines |
| Grey/grey-800 | #222222 | Pagination active bg |
| GREYSCALE/0 | #FFFFFF | Tab active text, SOLD OUT text, date tag text |
| Brown (SOLD OUT dark) | #692A09 | Second SOLD OUT tag variant |

### Assets to Download (0)

Không cần download asset mới — tất cả icons đã có sẵn trong codebase:
- Calendar icon: inline SVG (existing in `content-tour-guide3.php`)
- Motorbike icon: uploaded media `/wp-content/uploads/` (existing)
- Duration icon (Group): inline SVG (existing)
- Location icon: inline SVG (existing)
- Road icon: inline SVG (existing)
- Eye icon: inline SVG (existing in `content-tour-guide3.php`)

### Fonts

| Family | Source | Weights | Load Method |
|--------|--------|---------|-------------|
| Trip Sans | Local (`assets/font/`) | Regular (400), Medium (500), Bold (700/800) | Existing `@font-face` |

### Data Architecture

Giữ nguyên query pattern hiện tại:
- CPT: `tour-guide`
- Taxonomy filter: `callendar` = 'yes' AND `datetime` = '{month-slug}-{year}'
- ACF fields trên tour-guide: `date_time` (repeater) → `ngay_di`, `ngay_ve`, `slot_number`
- ACF fields trên page: `tour_price`, `duration`, `short_destination`, `highlight`, `destination`
- Template part: `content-tour-guide3.php` — **sửa card HTML** để match Figma layout mới

### PHP Logic thay đổi

1. **Year detection**: `$current_yr = isset($_GET['yr']) ? intval($_GET['yr']) : intval(date('Y'));`
2. **Render tất cả 12 tháng** cho year đã chọn (giữ pattern hiện tại: loop months + shortcode)
3. **Wrap mỗi tháng** trong `div[data-month]` để JS filter
4. **Bỏ Swiper wrapper** — output cards trực tiếp trong grid container
5. **Month tabs** thay thế year filter + dot-timeline
6. **Card template**: sửa `content-tour-guide3.php` cho layout mới (hoặc inline trong `tour-callendar.php`)

### JS Logic thay đổi

1. **Month tab click**: toggle `.active` class, show/hide cards by `data-month`
2. **Default active month**: current month (nếu year = current year), January (nếu year khác)
3. **Client-side pagination**: ẩn cards ngoài page range, hiển thị 16/page
4. **Pagination render**: generate numbered buttons dựa trên total cards visible
5. **Bỏ Swiper init** — không cần carousel nữa

### CSS Constraints (cho builder)

- NO `gap` property — dùng `margin` trên children
- NO `aspect-ratio` — dùng explicit width/height
- rem divisor = **16** cho cả desktop (1600px) và mobile (375px)
- BEM naming cho class mới (prefix `.callendar-`)
- Breakpoint duy nhất: `@media screen and (max-width: 639.98px)`

### Asset Enqueue

Giữ nguyên — đã có trong `tour-callendar.php`:
```php
wp_enqueue_style('tourCallendar', get_theme_file_uri() . '/assets/css/tourCallendar.css');
```
**Bỏ** Swiper CDN script (không cần cho grid layout).

---

### Tóm tắt scope

- Sửa **3 file hiện có**: `tour-callendar.php`, `tourCallendar.css`, `tourCallendar.js`
- Có thể sửa `content-tour-guide3.php` (card template) cho layout mới
- **KHÔNG** tạo file/folder mới
- **KHÔNG** thay đổi data architecture (CPT, taxonomy, ACF)
- **KHÔNG** cần download assets mới

Ready to build? → Implement trực tiếp vào legacy files.
