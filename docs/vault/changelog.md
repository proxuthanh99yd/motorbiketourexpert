# Changelog

### 2026-05-13 — Fix TypeError trên tourPrices.js khi không có bike popup
- **Files:** `assets/js/tourPrices.js`
- **Type:** fix
- **Note:** Thêm null guard cho `.bike-popup-overlay` (line 51). Script load trên cả `tour-price.php` và `single-tour-guide.php`; trang sau không có markup bike popup nên `addEventListener` throw "Cannot read properties of null". Guard tránh crash, các `forEach` còn lại đã an toàn vì lặp trên NodeList rỗng.

### 2026-05-12 — Calendar page redesign: grid + month tabs + pagination
- **Files:** `tour-callendar.php`, `content-tour-guide3.php`, `assets/css/tourCallendar.css`, `assets/js/tourCallendar.js`
- **Type:** feat
- **Note:** Replaced Swiper carousel layout with 4-column card grid, month pill tabs (Jan-Dec), and client-side pagination (16 cards/page). Year filter changed from JS click to `?yr=YYYY` URL param. Card template rewritten to match Figma design: image with duration/sold-out tags, price, title with bike icon, date/destination details, slot status footer. Removed Swiper and GSAP CDN dependencies. BEM naming with `.callendar-` prefix.

### 2026-05-12 — Mega-menu "Join a Group": CSS + JS image-swap
- **Files:** `header.php` (inline `<style>` block trước `</head>`), `footer.php` (JS handler mới sau khối blog hover swap)
- **Type:** feat
- **Note:** Inline CSS site-wide (header.php chạy mọi page) cho `.join-group-tab-navbar` / `.hover-popup-join-group` / `.img-join-group` — mirror style và hover behavior từ `.blog-tab-navbar`. JS `img_join_group` hover-swap thêm vào `footer.php`. Lý do inline thay vì thêm vào `assets/css/header.css`: file đó hiện không enqueue ở đâu cả; Customizer Additional CSS (post 330) là nơi style mega-menu hiện đang ở nhưng MCP write vào đó rủi ro do post_content escape.

### 2026-05-12 — Thêm mega-menu "Join a Group" vào header
- **Files:** `header.php`, ACF field group "All Tour" (ID 4467) — thêm tab + repeater `menu_join_a_group` (IDs 8548/8549) với 3 subfields: `ten_page` (text), `duong_dan_page` (url), `image` (return URL)
- **Type:** feat
- **Note:** Tab + repeater do user thêm thủ công vào field group "All Tour" trên Options page Site Setting. Wire vào `generate_menu_html()` trong `header.php` (block giữa `tour-tab-navbar` và `blog-tab-navbar`) — trigger bằng CSS class `join-group-tab-navbar` trên menu item; render dùng wrapper `.join-group-navbar > .hover-popup-join-group > .img-join-group` (cần CSS riêng — chưa style).
