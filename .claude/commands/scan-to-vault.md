---
description: Quét toàn bộ project và tạo/cập nhật notes trong Obsidian vault (docs/vault)
allowed-tools: Read, Bash(find *), Bash(ls *), Bash(cat *), Bash(git log *), Bash(git status *), Bash(git branch *), Bash(wc *), Bash(date *)
argument-hint: "[tên note (tuỳ chọn)] [--full để quét sâu hơn]"
---

# 🔍 Scan Project → Obsidian Vault

## Mục tiêu
Quét cấu trúc và nội dung project hiện tại, sau đó tạo/cập nhật các note Markdown chuẩn Obsidian trong thư mục `docs/vault/`.

## Tham số
- `$ARGUMENTS` — tên file note muốn tạo (không bắt buộc). Mặc định: `project-snapshot`.
- Nếu có `--full` trong `$ARGUMENTS`, thực hiện quét sâu (đọc từng file quan trọng).

---

## Bước 1 — Thu thập thông tin project

Chạy các lệnh sau để lấy ngữ cảnh:

**Cấu trúc thư mục (2 cấp):**
```
!`find . -maxdepth 2 -not -path '*/node_modules/*' -not -path '*/.git/*' -not -path '*/.claude/*' -not -path '*/dist/*' -not -path '*/__pycache__/*' | sort`
```

**Thống kê file theo loại:**
```
!`find . -not -path '*/node_modules/*' -not -path '*/.git/*' -type f | sed 's/.*\.//' | sort | uniq -c | sort -rn | head -20`
```

**Git status và branch hiện tại:**
```
!`git status --short 2>/dev/null || echo "(không phải git repo)"`
!`git branch --show-current 2>/dev/null`
!`git log --oneline -10 2>/dev/null || echo "(chưa có commit)"`
```

**Các file cấu hình quan trọng (đọc nếu tồn tại):**
- @package.json (nếu có)
- @pyproject.toml (nếu có)
- @Cargo.toml (nếu có)
- @README.md (nếu có)
- @CLAUDE.md (nếu có)

**Số dòng code (ước lượng):**
```
!`find . -not -path '*/node_modules/*' -not -path '*/.git/*' -not -path '*/dist/*' -type f \( -name '*.ts' -o -name '*.tsx' -o -name '*.js' -o -name '*.jsx' -o -name '*.py' -o -name '*.rs' -o -name '*.go' \) | xargs wc -l 2>/dev/null | tail -1`
```

---

## Bước 2 — Xác định tên và đường dẫn note

- Nếu `$ARGUMENTS` chứa tên cụ thể (không phải `--full`): dùng tên đó.
- Nếu không có hoặc chỉ có `--full`: dùng tên mặc định `project-snapshot`.
- Đường dẫn output: `docs/vault/<tên-note>.md`
- Tạo thư mục nếu chưa có: `!`mkdir -p docs/vault``

---

## Bước 3 — Tạo Obsidian note

Tạo file Markdown với cấu trúc sau. Điền thông tin thực tế từ bước 1.

```markdown
---
tags: [project, snapshot, claude-scan]
created: <ngày hiện tại ISO 8601>
updated: <ngày hiện tại ISO 8601>
project: <tên thư mục gốc>
branch: <git branch hiện tại hoặc "N/A">
---

# 📦 Project Snapshot — <tên project>

> Auto-generated bởi `/scan-to-vault` · {{date}}

## 🗂 Cấu trúc thư mục

```
<kết quả find ở bước 1, dạng tree>
```

## 🔧 Thông tin kỹ thuật

| Thuộc tính | Giá trị |
|---|---|
| Ngôn ngữ chính | (phát hiện từ file extensions) |
| Framework / Runtime | (từ package.json / pyproject.toml / ...) |
| Tổng số dòng code | (từ wc -l) |
| Git branch | (từ git branch) |
| Trạng thái | (Clean / Có thay đổi chưa commit) |

## 📋 Dependencies chính

(Liệt kê top 10 dependencies quan trọng nhất từ package.json hoặc file tương tự)

## 🚀 Lệnh quan trọng

(Trích từ README hoặc scripts trong package.json)
- Build: `...`
- Dev: `...`
- Test: `...`

## 📝 Commits gần nhất

(10 commit cuối từ git log)

## 🗒 Ghi chú

<!-- Thêm ghi chú thủ công ở đây -->

## 🔗 Liên kết nội bộ

- [[README]]
- [[CLAUDE]]
```

---

## Bước 4 — Ghi file và báo cáo

1. Tạo/ghi đè file `docs/vault/<tên-note>.md` với nội dung trên.
2. Thông báo đường dẫn đầy đủ đã lưu.
3. Tóm tắt ngắn những gì đã quét được.
4. Nếu đã có file cũ, so sánh và nêu những thay đổi chính.
