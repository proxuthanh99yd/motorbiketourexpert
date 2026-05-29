---
model: claude-opus-4-6
---

# Figma Regen — Regenerate a Single Section

## Overview

Throw away one section's generated code and rebuild it from scratch. Use when a section is too far off to fix incrementally, or when the Figma node has changed substantially since the original `/figma-build`.

This is **destructive within the section folder** — the PHP / CSS / JS files are replaced. The page orchestrator, asset enqueue, WP page, ACF fields, and uploaded media are **not** touched.

## Usage

```
/figma-regen [section-hint]
/figma-regen [page-name]/[section-name]
/figma-regen [section-hint] [figma-url]      # Override the PLAN.md URL
```

**Examples:**

```
/figma-regen section-hero                    # Find unique section across pages
/figma-regen home-page/section-products      # Disambiguate if multiple matches
/figma-regen section-hero https://www.figma.com/design/.../?node-id=99-99   # Use a different node
```

---

## Instructions

### Step 1 — Locate Section + Load Plan

1.  Resolve the section folder (same logic as `/fix-to-figma` Step 4). If multiple matches → list and ask user to pick.
2.  Identify the parent `pageName` from the path: `template-parts/{pageName}/{section}/`.
3.  Read `template-parts/{pageName}/PLAN.md`.
4.  Find the section entry — extract:
    -   `nodeId` (or override from arg)
    -   `hasH1` (true / false)
    -   `plannedAssets` (filename → Figma node mapping)
    -   `existingDependencies` (common components)
    -   Section-specific text content (for ACF placeholder context)
5.  If PLAN.md is missing or has no entry for this section → fail clearly with the same message as `/fix-to-figma` Step 1.5.

### Step 2 — Confirm Before Wiping

Print:

```
Regenerate plan:
- Section: {section}
- Page: {page}
- Path: template-parts/{page}/{section}/
- Figma node: {nodeId}
- Will delete: index.php, assets/styles.css, assets/scripts.js, DIFF.md, VERIFIED.md
- Will keep: parent index.php (orchestrator), page-{page}.php, enqueue config, WP page, ACF, media

Continue? Reply "yes" to wipe + regenerate.
```

**Wait for user confirmation.** Regen is destructive at the file level — never skip the confirm.

### Step 3 — Wipe the Section Folder

```bash
rm -f template-parts/{page}/{section}/index.php
rm -f template-parts/{page}/{section}/assets/styles.css
rm -f template-parts/{page}/{section}/assets/scripts.js
rm -f template-parts/{page}/{section}/DIFF.md
rm -f template-parts/{page}/{section}/VERIFIED.md
# Leave assets/ directory in place (images shared via assetPaths)
```

Do not delete the `assets/images/{page}/` directory — those assets are page-level and shared across sections.

### Step 4 — Spawn component-generator

```
Agent({
  subagent_type: "component-generator",
  prompt: `Regenerate section from Figma.
    Input: {
      "sectionName": "{section}",
      "templateName": "{section}",
      "pageName": "{page}",
      "outputPath": "template-parts/{page}/{section}/",
      "nodeId": "{nodeId}",
      "hasH1": {hasH1 from PLAN},
      "remDivisor": 16,
      "assetPaths": { ...assetMap from page assets dir... },
      "existingDependencies": [ ...common components from PLAN... ]
    }`
})
```

The generator does its full Step 1–7 pipeline including the mandatory screenshot self-check.

### Step 5 — Spawn visual-verifier (report-only)

After the generator returns, run a fresh verifier in `mode: "report"` so the user sees what (if anything) didn't match on the first pass:

```
Agent({
  subagent_type: "visual-verifier",
  prompt: `Verify the freshly regenerated section.
    Input: {
      "sectionName": "{section}",
      "pageName": "{page}",
      "sectionPath": "template-parts/{page}/{section}/",
      "nodeId": "{nodeId}",
      "mode": "report",
      "siteUrl": "http://motorbiketourexpert.local",
      "pageSlug": "{page}"
    }`
})
```

This writes a new `DIFF.md` if there are mismatches, or leaves no DIFF.md if the generator nailed it.

### Step 6 — Report

```
## Regen Complete: {section}

Files written:
- template-parts/{page}/{section}/index.php
- template-parts/{page}/{section}/assets/styles.css
- template-parts/{page}/{section}/assets/scripts.js (if interactive)

Verification: {N} 🔴 / {N} 🟡 / {N} 🟢
DIFF.md: {written | not needed (zero mismatches)}

### Next

- If DIFF.md exists → review and run `/figma-fix-all {page}` or `/fix-to-figma {section}` to apply
- Open LocalWP and visually check the section
```

---

## Rules

1.  **One section at a time.** This command does NOT regen the whole page. For full-page regen → re-run `/figma-build`.
2.  **Always confirm before wiping.** File deletes are irreversible.
3.  **Never touch shared state**: page orchestrator, enqueue config, WP page, ACF fields, media uploads. Only the section's own PHP/CSS/JS + diff/verified markers.
4.  **PLAN.md is the source of truth** for `hasH1`, `assetPaths`, `existingDependencies`. The URL arg only overrides `nodeId`.
5.  **Always run the verifier after regen** so the user immediately sees the new diff state.
6.  **Do not auto-fix** the verifier output. Same rule as `/figma-build` — report only; user decides.
