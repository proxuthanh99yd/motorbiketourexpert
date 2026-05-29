## Plan: Available Tour To Join (Redesign)

**Figma:** https://www.figma.com/design/Jl9g4aUpZCTvj22vS6shZZ/Motorbike-Tour-Expert?node-id=6219-50071&m=dev
**Scope:** Single Section — redesign existing `<div class="available-join">` in `customhome.php` line 7223
**Design:** 1600×788px | rem divisor: 16 | Viewport: desktop
**Layout:** Content area 1400px wide (100px padding left/right), full-width section
**Pattern:** Legacy flat-file — modify `customhome.php` + `customHomepage.css` trực tiếp

**CSS Constraints:**

-   NO `gap` — dùng `margin` trên children
-   NO `aspect-ratio` — dùng explicit width/height
-   NO `px` units — chỉ `rem` (ngoại trừ `1px` borders)
-   rem divisor = **16** cho cả desktop (1600px) và mobile (375px)

**Screenshot:**
![Figma screenshot](figma-screenshot.png)

---

### Thay đổi tổng quan

**OLD (hiện tại):** Timeline circles chọn tháng (Jan–Dec) → AJAX load → Swiper cards hiển thị tour dạng card có ảnh + price + title + details

**NEW (Figma):** Bảng dữ liệu (table layout) với 6 cột, hiển thị nhiều tours gộp theo tháng, có year navigation, gradient overlay ở dưới, nút "VIEW MORE"

> **Decisions confirmed by user:**
>
> - **Group Size column:** GIỮ — value lấy từ `date_time` repeater → `slot_number` (đã có sẵn, không tạo ACF field mới). Hiển thị `"{slot_number} Riders"`.
> - **Mobile (<640px):** Horizontal-scroll table — giữ nguyên layout 6 cột, wrap table trong container `overflow-x: auto`, user scroll ngang để xem các cột.

---

### Component Breakdown

| #   | Component           | Node ID              | Description                                                             | Repeated     |
| --- | ------------------- | -------------------- | ----------------------------------------------------------------------- | ------------ |
| 1   | section-header      | 6271:8191            | Title "AVAILABLE TOUR TO JOIN" + description + year nav (2023 ← → 2024) | —            |
| 2   | year-nav-prev       | 6271:8192            | Năm trước (active, orange): "2023"                                      | —            |
| 3   | year-nav-next       | 6271:8197            | Năm sau (inactive, grey): "2024 →"                                      | —            |
| 4   | table-wrapper       | 6224:3478            | Container cho toàn bộ bảng, padding 0 6.25rem                           | —            |
| 5   | table-header        | 6224:3088 + siblings | Row header 6 cột, bg orange, icon + text trắng                          | —            |
| 6   | table-row           | —                    | Mỗi row = 1 tour entry, 6 cells bordered                                | ×9 (visible) |
| 7   | column-month        | 6224:3141            | Cột "Month", w=133px, month name bold, rowspan khi trùng tháng          | —            |
| 8   | column-tour-names   | 6314:8065            | Cột "Tour names", w=348px, tour name + "View more" link                 | —            |
| 9   | column-tour-dates   | 6224:3175            | Cột "Tour Dates", flex, "date → date" format                            | —            |
| 10  | column-tour-price   | 6224:3386            | Cột "Tour price", w=188px, "from $XXX USD"                              | —            |
| 11  | column-group-size   | 6224:3426            | Cột "Group Size", w=242px, `"{slot_number} Riders"` (từ date_time repeater) | —        |
| 12  | column-availability | 6224:3238            | Cột "Availability (AVAI)", w=216px, date                                | —            |
| 13  | overlay-gradient    | 6391:51850           | Gradient overlay bottom: white 90% → transparent, h=165px               | —            |
| 14  | btn-view-more       | 6391:51866           | Button orange "VIEW MORE" + chevron down icon                           | —            |

### Column Widths (tổng 1400px)

| Column       | Figma Width  | rem (÷16) | CSS Approach                       |
| ------------ | ------------ | --------- | ---------------------------------- |
| Month        | 133px        | 8.3125rem | `width: 8.3125rem; flex-shrink: 0` |
| Tour names   | 348px        | 21.75rem  | `width: 21.75rem; flex-shrink: 0`  |
| Tour Dates   | 278px (flex) | —         | `flex: 1 0 0; min-width: 0`        |
| Tour price   | 188px        | 11.75rem  | `width: 11.75rem; flex-shrink: 0`  |
| Group Size   | 242px        | 15.125rem | `width: 15.125rem; flex-shrink: 0` |
| Availability | 216px        | 13.5rem   | `width: 13.5rem; flex-shrink: 0`   |

### Table Header Row

-   Background: `#F96515` (orange-500)
-   Border: `1px solid rgba(69,69,69,0.3)` trái phải
-   Padding: `1.125rem 1.25rem` (18px 20px)
-   Height: `3.75rem` (60px)
-   Mỗi cột có icon (24×24px) + text bold white

### Table Data Cells

-   Border: `1px solid #C5C5C5`
-   Padding: `1.1875rem 1.25rem 1.125rem` (19px 20px 18px)
-   Height: `3.5rem` (56px)
-   Negative margin bottom `-1px` để collapse borders (trừ row cuối)
-   **Month column (January):** Rowspan 3 rows = height `10.375rem` (166px), text bold
-   **Tour names:** Text regular, một số có `View more` link (orange, underline)
-   **Tour Dates:** Format `"Jan 21, 2024 → Jan 21, 2024"` với arrow icon giữa
-   **Tour price:** `"from"` (regular) + `"$209 USD"` (bold, orange)
-   **Group Size:** `"{slot_number} Riders"` (regular) — value lấy từ `date_time` repeater → sub-field `slot_number`
-   **Availability:** Date format `"Jan 14, 2024"` (regular)

---

### Typography (8 unique styles)

| #   | Element                       | Figma                            | CSS                                                                                                                                       |
| --- | ----------------------------- | -------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- |
| 1   | Section title                 | 36px/Ultra/1.1/0.36px tracking   | `font-size: 2.25rem; font-weight: 900; line-height: 1.1; letter-spacing: 0.0225rem; font-family: "Trip Sans"; text-transform: uppercase;` |
| 2   | Year active (2023)            | 24px/Ultra/1.1/0.24px/orange     | `font-size: 1.5rem; font-weight: 900; line-height: 1.1; letter-spacing: 0.015rem; color: #F96515;`                                        |
| 3   | Year inactive (2024)          | 24px/Ultra/1.1/0.24px/grey       | `font-size: 1.5rem; font-weight: 900; line-height: 1.1; letter-spacing: 0.015rem; color: #6A6A6A;`                                        |
| 4   | Description                   | 14px/Regular/1.5/0.035px/#3D3D3D | `font-size: 0.875rem; font-weight: 400; line-height: 1.5; letter-spacing: 0.0022rem; color: #3D3D3D; text-align: center;`                 |
| 5   | Column header                 | 20px/Bold/1.2/white              | `font-size: 1.25rem; font-weight: 700; line-height: 1.2; color: #FFFFFF;`                                                                 |
| 6   | Cell text regular             | 16px/Regular/1.2/0.2px/#454545   | `font-size: 1rem; font-weight: 400; line-height: 1.2; letter-spacing: 0.0125rem; color: #454545;`                                         |
| 7   | Cell text bold (month, price) | 16px/Bold/1.2/0.2px              | `font-size: 1rem; font-weight: 700; line-height: 1.2; letter-spacing: 0.0125rem;`                                                         |
| 8   | Button text                   | 14px/Bold/1.2/white              | `font-size: 0.875rem; font-weight: 700; line-height: 1.2; color: #FFFFFF; text-align: center;`                                            |

### Colors

| Token             | Value     | Usage                                                      |
| ----------------- | --------- | ---------------------------------------------------------- |
| Orange/orange-500 | `#F96515` | Header bg, active year, price, "View more" link, button bg |
| Grey/grey-900     | `#1A1A1A` | Section title                                              |
| Grey/grey-500     | `#3D3D3D` | Description text                                           |
| GREYSCALE/50      | `#454545` | Cell text                                                  |
| GREYSCALE/40      | `#6A6A6A` | Inactive year                                              |
| GREYSCALE/10      | `#C5C5C5` | Cell borders                                               |
| GREYSCALE/0       | `#FFFFFF` | Header text, button text, overlay gradient                 |

---

### Assets to Download (9)

| #   | Type | Filename                    | Source Node         | Description                  |
| --- | ---- | --------------------------- | ------------------- | ---------------------------- |
| 1   | icon | `ic-calendar-event.svg`     | 6318:54761          | Column header "Month"        |
| 2   | icon | `ic-motorbike-tour.svg`     | 6318:54860          | Column header "Tour names"   |
| 3   | icon | `ic-calendar-check.svg`     | 6318:6481           | Column header "Tour Dates"   |
| 4   | icon | `ic-dollar-circle.svg`      | 6318:54753          | Column header "Tour price"   |
| 5   | icon | `ic-user-edit.svg`          | 6352:53738          | Column header "Group Size"   |
| 6   | icon | `ic-calendar-days.svg`      | 6318:54764          | Column header "Availability" |
| 7   | icon | `ic-arrow-right-sm.svg`     | (inline)            | Arrow between tour dates "→" |
| 8   | icon | `ic-arrow-right-year.svg`   | 6271:8199           | Arrow next to year "2024 →"  |
| 9   | icon | `ic-chevron-down-white.svg` | I6391:51866;41:1451 | "VIEW MORE" button chevron   |

**Download location:** `assets/image/customhome/` (hoặc inline SVG cho icons nhỏ)

---

### Text Content

```yaml
section-available-join:
    title: "AVAILABLE TOUR TO JOIN"
    description: "We primarily organize private tours based on our clients' preferred dates. However, if you travel alone or prefer to tour with other riders, you can join one of our listed available tours with set departure dates below"
    button: { title: "VIEW MORE", url: "/callendar" }
    columns:
        - { icon: ic-calendar-event.svg, label: "Month" }
        - { icon: ic-motorbike-tour.svg, label: "Tour names" }
        - { icon: ic-calendar-check.svg, label: "Tour Dates" }
        - { icon: ic-dollar-circle.svg, label: "Tour price" }
        - { icon: ic-user-edit.svg, label: "Group Size" }
        - { icon: ic-calendar-days.svg, label: "Availability (AVAI)" }
    # Data is dynamic — pulled from tour-guide CPT via content_join_tour()
```

### Data Requirements (ACF fields trên tour-guide CPT — tất cả đã có sẵn)

| Field                                  | Status      | Mapping                              |
| -------------------------------------- | ----------- | ------------------------------------ |
| `date_time` (repeater) → `ngay_di`     | ✅ Existing | Tour Dates (start), Month grouping   |
| `date_time` (repeater) → `ngay_ve`     | ✅ Existing | Tour Dates (end)                     |
| `date_time` (repeater) → `slot_number` | ✅ Existing | **Group Size column: `"{slot_number} Riders"`** + có thể dùng cho Availability status |
| `tour_price`                           | ✅ Existing | Tour price column: "from $XXX USD"   |
| Post title                             | ✅ Existing | Tour names column                    |
| Post permalink                         | ✅ Existing | "View more" link                     |

> **Group Size mapping:** dùng trực tiếp `slot_number` từ repeater `date_time` (đã có sẵn — không tạo ACF field mới, không thêm sub-field). Format hiển thị: `"{slot_number} Riders"`. Nếu `slot_number == 1` → fallback `"1 Rider"`.

### Data Flow Changes

**OLD:**

1. Page load → `content_join_tour()` shortcode → query tours by next month + current year
2. User click month circle → AJAX `get_ajax_filter_join_tour_home` → re-render swiper
3. User click year arrow → AJAX filter by new year + current month

**NEW:**

1. Page load → query ALL tours for current year, group by month
2. User click year "2024 →" → AJAX reload table for new year
3. Table shows max ~9 rows (truncated by overlay), "VIEW MORE" links to `/callendar`
4. January spans 3 rows (rowspan behavior via CSS height)

---

### Fonts

| Family    | Source           | Weights                                | Status            |
| --------- | ---------------- | -------------------------------------- | ----------------- |
| Trip Sans | Local (existing) | Regular (400), Bold (700), Ultra (900) | ✅ Already loaded |

---

### Files to Modify

```
customhome.php                     # Lines 7223–7371: replace available-join HTML
├── Remove: month timeline circles (lines 7233–7366)
├── Remove: shortcode call (line 7367)
├── Add: table header row with 6 columns
├── Add: table body with dynamic tour data
├── Add: gradient overlay div
├── Change: button from "VIEW ALL" to "VIEW MORE" with icon
│
assets/css/customHomepage.css      # Lines 2315–2510+: rewrite .available-join CSS
├── Remove: .available-join-time-* circle styles
├── Remove: .tourToJoinSwiper styles
├── Add: table layout styles (flexbox columns)
├── Add: .available-join-table-* styles
├── Add: overlay gradient styles
├── Add: VIEW MORE button styles
│
template-parts/filter_join_tour_home.php   # Complete rewrite
├── Remove: swiper wrapper
├── Add: table rows output (month | tour name | dates | price | group size | availability)
│
functions.php                      # Modify content_join_tour() function (~line 2065)
├── Change: query ALL months for year (not just single month)
├── Change: return format (table rows instead of swiper slides)
│
assets/image/customhome/           # New directory for section icons
├── ic-calendar-event.svg
├── ic-motorbike-tour.svg
├── ic-calendar-check.svg
├── ic-dollar-circle.svg
├── ic-user-edit.svg
├── ic-calendar-days.svg
└── ic-chevron-down-white.svg
```

**Total changes:** 4 files modified + 7 icon assets downloaded

---

### Implementation Notes

1. **Legacy pattern**: Đây là sửa section trong `customhome.php` (7615 dòng) — KHÔNG tạo section-based structure mới. Giữ nguyên pattern flat-file.

2. **Table layout dùng flexbox** (không dùng `<table>` HTML): Mỗi column là 1 flex column container, rows được tạo bằng cells stacked theo `flex-direction: column`. Giống cách Figma structure: 6 column frames side-by-side.

3. **Month rowspan**: January chiếm 3 rows = set height `10.375rem` (166px) thay vì CSS rowspan. Cell chứa text "January" centered vertically.

4. **Overlay gradient**: `background: linear-gradient(to top, rgba(255,255,255,0.9) 35.95%, rgba(255,255,255,0) 100%)`, height `10.3125rem` (165px), positioned absolute bottom.

5. **VIEW MORE button**: Position absolute, centered, z-index above overlay. Bg `#F96515`, border `1px solid #F96515`, padding `0.75rem 1.5rem`, height `3rem`.

6. **"View more" inline links**: Chỉ xuất hiện trong 3 rows đầu (January tours). Text orange `#F96515`, underline. Có thể là link đến tour detail page.

7. **AJAX year navigation**: Giữ mechanism AJAX hiện có, nhưng thay đổi response format từ swiper → table rows.

8. **Mobile responsive (<640px) — Horizontal-scroll table:**
    - Giữ nguyên markup table 6 cột (không đổi sang card)
    - Wrap `.available-join-table` trong wrapper `.available-join-table-scroll`:
        ```css
        @media screen and (max-width: 639.98px) {
            .available-join-table-scroll {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                margin: 0 -1.25rem; /* break out of section padding để scroll edge-to-edge */
                padding: 0 1.25rem;
            }
            .available-join-table {
                min-width: 56.25rem; /* giữ tổng width ~900px để 6 cột không bị crush */
            }
        }
        ```
    - Column widths giữ nguyên (rem absolute) — không scale xuống trên mobile
    - Section title scale xuống `1.5rem` (24px) trên mobile
    - Year nav font-size `1.125rem` (18px) trên mobile
    - Section padding mobile `0 1.25rem` (thay vì 6.25rem desktop)
    - Overlay gradient + VIEW MORE button position absolute, span toàn section (KHÔNG scroll cùng table — overlay nằm ngoài scroll wrapper)
    - Optional: thêm scroll indicator (gradient fade phải) gợi ý user scroll ngang

---

### Confirmed decisions

1. ✅ **Group Size column:** GIỮ — value = `slot_number` từ `date_time` repeater. Format `"{slot_number} Riders"` (fallback `"1 Rider"` nếu = 1).
2. ✅ **Mobile responsive (<640px):** Horizontal-scroll table — wrap table trong `overflow-x: auto`, giữ nguyên 6 cột, table `min-width: 56.25rem`. Overlay gradient + VIEW MORE button nằm ngoài scroll wrapper. Chi tiết ở Implementation Notes #8.

Ready to build → chạy `/figma-build` hoặc xác nhận để tiếp tục.
