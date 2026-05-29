# Project Snapshot — flatsome-child (motorbiketourexpert.local)

## Trạng thái gần nhất

- **Timestamp:** 2026-05-12
- **Task:** Calendar page redesign — grid layout with month tabs and pagination
- **Files:** `tour-callendar.php`, `content-tour-guide3.php`, `assets/css/tourCallendar.css`, `assets/js/tourCallendar.js`
- **Branch:** fix-level

## Mega-menu hiện có trong header

| Trigger CSS class | ACF repeater (option) | Wrapper |
|---|---|---|
| `about-us-tab-navbar` | `menu_about_us` | `.tab-about-us-navbar > .hover-popup-about-us` |
| `tour-tab-navbar` | `danh_sach_danh_muc_tour` | `.tab-tour-navbar > .hover-popup-tour` |
| `blog-tab-navbar` | `danh_muc_blog` | `.blog-us-navbar > .hover-popup-blog` |
| `join-group-tab-navbar` | `menu_join_a_group` | `.join-group-navbar > .hover-popup-join-group` |

Render logic: `header.php` → `generate_menu_html()` (~line 512).
