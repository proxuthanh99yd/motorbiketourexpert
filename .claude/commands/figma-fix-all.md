---
model: claude-opus-4-6
---

# Figma Fix All — Batch Apply All Pending Diffs

## Overview

After `/figma-build` has produced diff reports for every section (one `DIFF.md` per section folder), this command applies all fixes in parallel — one `visual-verifier` per section in `mode: "fix"`.

This is the **explicit approval gate** the workflow requires: nothing auto-fixes during `/figma-build`. The user runs this command (or `/fix-to-figma` per section) when they decide to apply changes.

## Usage

```
/figma-fix-all                 # Auto-detect: find all DIFF.md under template-parts/
/figma-fix-all [page-name]     # Limit to one page
/figma-fix-all [page-name] [section-name]    # Single section (same as /fix-to-figma)
```

---

## Instructions

### Step 1 — Discover Pending Diffs

```bash
# All pages
find template-parts -name "DIFF.md" -not -path "*/node_modules/*" 2>/dev/null

# Single page
find template-parts/{pageName} -name "DIFF.md" 2>/dev/null
```

For each `DIFF.md` found, parse the frontmatter to extract:

-   `section` — section name
-   `page` — page name
-   `nodeId` — Figma node ID
-   `summary` — count of 🔴 / 🟡 / 🟢

If no `DIFF.md` files found → tell user:

> "Không có DIFF.md nào pending. Chạy `/figma-build` trước (nó tạo DIFF.md per section), hoặc tất cả sections đã verified rồi (có VERIFIED.md)."

### Step 2 — Show Plan & Confirm

Print a summary table:

```
Pending diffs ({total} sections):

| Section | Page | 🔴 | 🟡 | 🟢 |
|---------|------|----|----|-----|
| section-hero | home-page | 4 | 1 | 1 |
| section-about | home-page | 2 | 0 | 3 |
| ... | ... | ... | ... | ... |

Total: {N} 🔴 mismatches, {N} 🟡 rule violations, {N} 🟢 suggestions.

🔴 + 🟡 will be fixed. 🟢 (notes) will be ignored.

Continue? Reply "yes" to apply, or "skip section-X, section-Y" to exclude specific ones.
```

**Wait for user confirmation before proceeding.** This is the explicit approval gate — never skip it.

### Step 3 — Spawn Verifiers in Parallel (mode: "fix")

For each section the user confirmed:

```
Agent({
  subagent_type: "visual-verifier",
  prompt: `Apply pending diffs.
    Input: {
      "sectionName": "{section}",
      "pageName": "{page}",
      "sectionPath": "template-parts/{page}/{section}/",
      "nodeId": "{nodeId}",
      "mode": "fix",
      "siteUrl": "http://motorbiketourexpert.local",
      "pageSlug": "{page}"
    }
    A DIFF.md already exists at {sectionPath}/DIFF.md — use it as the diff list.
    After all fixes converge: delete DIFF.md, write VERIFIED.md.`
})
```

**Run ALL in parallel.** Each verifier reads its own `DIFF.md`, applies edits, re-verifies, writes `VERIFIED.md`.

### Step 4 — Aggregate Results

After all verifiers return, print:

```
## Fix-All Complete

| Section | Fixes Applied | Status |
|---------|---------------|--------|
| section-hero | 5 | ✅ Verified |
| section-about | 2 | ✅ Verified |
| section-products | 7 | ⚠️ 1 remaining issue |
| ... | ... | ... |

Files modified: {total count}
Sections verified: {N} / {total}

### Remaining Issues

(Any section where verifier could not reach zero mismatches — list with reason)

### Next Steps

- [ ] Open LocalWP `{siteUrl}` and visually check each section
- [ ] Report anything that still looks off — `/fix-to-figma {section} [issue]`
```

---

## Rules

1.  **Always confirm before fixing.** Never skip Step 2. The whole point of this command is the explicit approval gate.
2.  **Parallelize Step 3.** Sections are independent — one verifier per section, all at once.
3.  **Skip 🟢 notes by default.** Only fix 🔴 MISMATCH + 🟡 RULE. Notes are suggestions, not failures.
4.  **Honor `--skip section-X` filters** from user's confirmation reply.
5.  **Delete `DIFF.md` after fix, write `VERIFIED.md`.** State tracking is managed by `visual-verifier`, not this command — just make sure the agent does it.
6.  **Don't re-fix already-verified sections** — if a section has `VERIFIED.md` and no `DIFF.md`, skip it (and note in output).
