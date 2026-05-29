# `.claude/` — Figma → WordPress Pipeline

Bộ agents + slash commands tự động hoá flow **Figma URL → WordPress page hoàn chỉnh** (PHP + CSS + JS + ACF + media). Pixel-perfect ưu tiên. Không bao giờ auto-fix — chỉ fix khi mày bảo.

---

## TL;DR — flow chuẩn

```
1.  /figma-plan <figma-url>       # Tạo PLAN.md (review trước khi build)
2.  /figma-build [page-name]      # Build code + ghi DIFF.md per section
3.  Review DIFF.md ở từng section
4.  /figma-fix-all [page-name]    # Apply hàng loạt (confirm gate)
    HOẶC
    /fix-to-figma <section>       # Fix 1 section (auto-đọc PLAN+DIFF)
    HOẶC
    /figma-regen <section>        # Wipe + rebuild 1 section nếu lỗi nặng
5.  Mỗi section verified → VERIFIED.md ghi nhận
6.  /wp-setup [page-name]         # (Nếu chưa) tạo WP page + ACF + media
```

---

## Slash commands

| Command                       | Mục đích                                                                  |
| ----------------------------- | ------------------------------------------------------------------------- |
| `/figma-plan <url>`           | Phân tích node Figma → ghi `template-parts/{page}/PLAN.md`. KHÔNG gen code |
| `/figma-build [page]`         | Đọc PLAN → spawn agents → verifier ghi `DIFF.md` (report-only)            |
| `/figma-fix-all [page]`       | Apply tất cả `DIFF.md` pending — confirm gate, parallel fix               |
| `/fix-to-figma <section>`    | Fix 1 section (auto-lookup PLAN.md + DIFF.md, không cần paste URL)        |
| `/figma-regen <section>`     | Wipe + rebuild 1 section từ Figma (giữ PLAN/WP/ACF nguyên)                |
| `/figma-plan-animation <url1> <url2>...` | Plan animation từ nhiều frame keyframe → `PLAN-ANIMATION.md`   |
| `/figma-build-animation`      | Build section có animation (dùng `component-generator` + GSAP/CSS/JS)     |
| `/wp-setup [page]`            | Tạo WP page + register ACF group + upload media + add menu (idempotent)   |
| `/audit-section <hint>`       | Read-only quality audit: BEM, rem, a11y, perf — không sửa file            |
| `/scan-to-vault [name]`       | Update `docs/vault/` — project snapshot, changelog                        |

### Đầu vào tối thiểu
- `/figma-plan`: cần Figma URL có `?node-id=`.
- Mọi lệnh `figma-*` khác: tự tìm `PLAN.md` mới nhất nếu không truyền `[page]`.
- `/fix-to-figma <section>` không URL: phải có `PLAN.md` để auto-lookup.

---

## Agents

| Agent                | Vai trò                                                                 | Parallel       | Model            |
| -------------------- | ----------------------------------------------------------------------- | -------------- | ---------------- |
| `asset-downloader`   | Download Figma assets → `assets/images/{page}/`, detect format          | 1×             | haiku-4-5        |
| `component-generator` | Gen 1 section: PHP + CSS + JS (+ animation nếu `hasAnimation`)         | 1 / section    | sonnet-4-6       |
| `page-assembler`     | Gom orchestrator, enqueue, page template, verify H1                     | 1×             | sonnet-4-6       |
| `wp-content-setup`   | Tạo WP page + ACF group (idempotent) + upload media + menu              | 1× (background)| haiku-4-5        |
| `visual-verifier`    | Diff code vs Figma → ghi `DIFF.md` (report) hoặc apply (`mode: "fix"`) | 1 / section    | sonnet-4-6       |

Tất cả agent đọc `.claude/skills/*.md` để biết quy ước project trước khi chạy.

---

## Skills (reference docs)

Đọc trước khi viết code:

| File                              | Khi dùng                                                |
| --------------------------------- | ------------------------------------------------------- |
| `skills/css-conventions.md`       | BEM, fluid rem system, forbidden props (gap/aspect-ratio/px) |
| `skills/js-conventions.md`        | ES module, Swiper/GSAP patterns, guard clauses          |
| `skills/php-template-conventions.md` | section structure, ACF patterns, escaping, image    |
| `skills/asset-enqueue-system.md`  | `import-css-js.php` mapping, module script setup       |

---

## State markers per section

Trong `template-parts/{page}/{section}/`:

| File         | Khi ghi                          | Ý nghĩa                                      |
| ------------ | -------------------------------- | -------------------------------------------- |
| `DIFF.md`    | `visual-verifier` mode=report    | Còn mismatch chưa fix. Frontmatter có summary 🔴/🟡/🟢 |
| `VERIFIED.md`| `visual-verifier` mode=fix xong  | Code khớp Figma tại timestamp đó             |

→ Section "clean" = có `VERIFIED.md` và không có `DIFF.md`.
→ Section "dirty" = có `DIFF.md`.
→ Section chưa build = không có cả hai.

---

## 3 scenario phổ biến

### A. Build 1 page mới từ Figma

```
/figma-plan https://www.figma.com/design/abc/MyPage?node-id=18-35
# → tạo template-parts/my-page/PLAN.md
# → mày review PLAN.md, sửa nếu cần (section list, asset list, text content)

/figma-build my-page
# → spawn asset-downloader → component-generator × N → page-assembler + wp-content-setup → visual-verifier × N
# → mỗi section có DIFF.md

# Review DIFF.md từng section. Nếu OK với mismatches → apply:
/figma-fix-all my-page
# → confirm gate → spawn verifier mode=fix parallel → DIFF.md xóa, VERIFIED.md ghi

# Mở LocalWP kiểm tra mắt
# Có chỗ vẫn lệch? Paste screenshot + báo:
/fix-to-figma section-hero font heading sai size
```

### B. Sửa 1 section đã build sẵn

```
# Cách 1: surgical fix
/fix-to-figma section-hero
# → đọc PLAN.md tìm Figma URL, đọc DIFF.md (nếu có) làm starting list
# → re-diff vs Figma → edit file → xóa DIFF.md → ghi VERIFIED.md

# Cách 2: nếu section quá lệch, làm lại từ đầu
/figma-regen section-hero
# → confirm wipe → component-generator rebuild → visual-verifier report
# → mày quyết định fix tiếp hay không
```

### C. Figma vừa update, đồng bộ lại

```
# Pull Figma URL mới (cùng nodeId, mới content)
/fix-to-figma section-hero
# → tự re-fetch get_design_context + get_screenshot
# → diff vs code hiện tại → edit → VERIFIED.md

# Hoặc nếu structure đổi nhiều:
/figma-regen section-hero https://www.figma.com/.../?node-id=99-99
```

---

## Quy tắc cứng (không được vi phạm khi gen/fix)

Từ `CLAUDE.md` + skills:

| Rule                     | Đúng                                                | Sai                       |
| ------------------------ | --------------------------------------------------- | ------------------------- |
| Không `gap`              | `.item + .item { margin-left: 1rem }`               | `gap: 1rem`               |
| Không `aspect-ratio`     | `padding-top: 56.25%` hoặc explicit `width`/`height` | `aspect-ratio: 16/9`     |
| Không `px` (trừ 1px border) | `font-size: 1.25rem`                              | `font-size: 20px`         |
| rem divisor = 16         | `40px / 16 = 2.5rem`                                | dùng base khác            |
| `<h1>` chỉ 1/page        | Hero/main section duy nhất                          | Nhiều h1                  |
| `wp_get_attachment_image()` | `wp_get_attachment_image($id, 'full', false, [...])` | `<img src="...">` thủ công |
| ACF dùng MCP             | `my-site-register-acf-field-group({ key, title, fields, location })` | `acf_add_local_field_group()` / `acf/register-field-group` (unstable name) |
| Image static             | `get_theme_file_uri('/assets/images/...')`          | hardcode URL              |
| BEM                      | `.section-hero__title--large`                       | `.heroTitle`              |
| No Vietnamese in code    | `.product-card__title`, `productCount`              | `.tieuDe`, `soLuong`      |

---

## Verifier mode flags

`visual-verifier` agent có 2 mode trong input:

```json
{ "mode": "report" }   // mặc định — chỉ ghi DIFF.md, không sửa
{ "mode": "fix" }      // apply diff, ghi VERIFIED.md
```

Quy tắc: **không lệnh nào tự gọi `mode: "fix"` trừ `/figma-fix-all` (sau confirm) và `/fix-to-figma` (user invoke explicit)**. Rule "khi nào bảo sửa mới sửa" enforce qua đây.

---

## Troubleshooting

### "Không có DIFF.md nào pending"
→ `/figma-build` đã chạy nhưng tất cả section khớp Figma 100% trên lần đầu. Lý tưởng nhưng hiếm — kiểm tra LocalWP để chắc.

### "Page already exists"
→ `/wp-setup` idempotent: detect page bằng `template: page-{name}.php`. Sẽ hỏi update ACF/media hay skip.

### "ACF group đã tồn tại"
→ `wp-content-setup` Step 1b dùng `existing_group_key` → ACF treat = update in-place. Safe để re-run.

### Assets fail download
→ `asset-downloader` retry 1 lần → fallback `get_screenshot` PNG. Log trong `failures`.

### `figma.com/api/mcp/asset/...` xuất hiện trong template
→ BUG. URL Figma asset hết hạn nhanh. Phải download về local rồi reference qua `get_theme_file_uri()`. Run `/fix-to-figma <section>` để fix.

### Section path không tìm được
→ `/fix-to-figma section-hero` ambiguous nếu có 2 page chứa `section-hero`. Dùng full path: `/fix-to-figma home-page/section-hero`.

---

## File layout sau khi build xong

```
themes/okhub-theme/
├── page-{page}.php                                # Template Name header
├── assets/images/{page}/                          # Downloaded từ Figma (d-/m-/ic- prefix)
├── template-parts/{page}/
│   ├── PLAN.md                                    # Tạo bởi /figma-plan
│   ├── index.php                                  # Page orchestrator
│   ├── assets/
│   │   ├── styles.css                             # @import sections
│   │   └── scripts.js                             # import section scripts
│   ├── section-hero/
│   │   ├── index.php
│   │   ├── DIFF.md      # hoặc VERIFIED.md
│   │   └── assets/
│   │       ├── styles.css
│   │       └── scripts.js
│   ├── section-about/
│   │   └── ...
│   └── ...
└── import-assets/import-css-js.php                # Updated bởi page-assembler
```

---

## Khi nào KHÔNG dùng pipeline này

- Sửa 1-2 dòng CSS đơn thuần → edit trực tiếp, đừng /fix-to-figma.
- Tạo component không có Figma → viết tay theo skills/css-conventions.md + skills/php-template-conventions.md.
- Refactor file lớn (>500 dòng) → split bằng tay, pipeline không lo việc này.
- Sửa data/content trong WP admin → mở wp-admin trực tiếp hoặc dùng MCP `my-site-*` tools.

---

## Update workflow này

Nếu thêm agent / command mới:

1. Thêm file vào `.claude/agents/` hoặc `.claude/commands/`.
2. Update bảng trong README này.
3. Update `CLAUDE.md` (slash commands table).
4. Log vào `docs/vault/changelog.md`.

Nếu đổi quy ước CSS/JS/PHP:

1. Update `.claude/skills/{name}.md`.
2. Update `CLAUDE.md` CRITICAL Rules nếu là rule cứng.

---

**Cập nhật cuối:** 2026-05-11 (Session 56)
