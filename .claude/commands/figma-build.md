---
model: claude-opus-4-6
---

# Figma Build

## Overview

Read `PLAN.md` and execute fully autonomously via specialized agents. Maximum parallelism at every step.

## Usage

```
/figma-build
/figma-build [page-name]
```

If no page-name given, find the most recent `PLAN.md` in `template-parts/*/`.

---

## Step 0 — Load Plan

Read `template-parts/{pageName}/PLAN.md`. Extract:

-   Page name, design dimensions, rem divisor
-   Section list with nodeIds, components, heading assignments (hasH1)
-   Common components list
-   Typography reference
-   Asset list with filenames and Figma node IDs
-   Font requirements
-   Text content (for wp-content-setup)

If PLAN.md doesn't exist → tell user to run `/figma-plan` first.

---

## Step 1 — Assets + Fonts (parallel)

Run **in parallel**:

### 1a. Spawn `asset-downloader` agent

```
Agent({
  subagent_type: "asset-downloader",
  prompt: `Download all Figma assets for {pageName}.
    Input: {
      "pageName": "{pageName}",
      "assetDir": "assets/images/{pageName}",
      "sections": [ { nodeId, sectionName, plannedAssets } ... from PLAN.md ]
    }`
})
```

Returns: `assetMap` (nodeId/filename → local path with detected extension).

### 1b. Font setup (main agent does this)

For each font in PLAN.md, check in order:

1. Already in `assets/fonts/stylesheet.css` or `import-css-js.php` → skip
2. Google Fonts → add `wp_enqueue_style` in `import-css-js.php` + preconnect
3. Local → download `.woff2` to `assets/fonts/{name}/`, add `@font-face`
4. Closest alternative → add with comment `/* get exact font from design team */`

**Wait for asset-downloader to complete** before Step 2. Pass `assetMap` to component-generators.

---

## Step 2 — Generate Templates (parallel)

### 2a. Common components first (if any)

Spawn one `component-generator` per common component from PLAN.md:

```
Agent({
  subagent_type: "component-generator",
  prompt: `Generate component.
    Input: {
      "sectionName": "{componentName}",
      "templateName": "{componentName}",
      "pageName": "{pageName}",
      "outputPath": "template-parts/components/{componentName}/",
      "nodeId": "{nodeId}",
      "hasH1": false,
      "remDivisor": 16,
      "assetPaths": { ...assetMap... }
    }`
})
```

**Run ALL in parallel.** Wait for all to complete.

### 2b. Sections (parallel)

Spawn one `component-generator` per section:

```
Agent({
  subagent_type: "component-generator",
  prompt: `Generate section.
    Input: {
      "sectionName": "{sectionName}",
      "templateName": "{templateName}",
      "pageName": "{pageName}",
      "outputPath": "template-parts/{pageName}/{templateName}/",
      "nodeId": "{nodeId}",
      "nodeRange": [...],
      "hasH1": {true/false from plan},
      "remDivisor": 16,
      "assetPaths": { ...assetMap... },
      "existingDependencies": [ ...common components from 2a... ]
    }`
})
```

**Run ALL section agents in parallel.** Wait for all to complete. Collect `filesCreated` from each.

---

## Step 3 — Assemble + WP Setup (parallel)

Run **in parallel**:

### 3a. Spawn `page-assembler` agent

```
Agent({
  subagent_type: "page-assembler",
  prompt: `Assemble page.
    Input: {
      "pageName": "{pageName}",
      "pageTitle": "{pageTitle}",
      "templateFile": "page-{pageName}.php",
      "layoutOrder": [...from plan...],
      "generatedSections": [...collected from Step 2...],
      "hasPageLevelAssets": true
    }`
})
```

### 3b. Spawn `wp-content-setup` agent (background)

```
Agent({
  subagent_type: "wp-content-setup",
  run_in_background: true,
  prompt: `Set up WordPress data.
    Input: {
      "pageName": "{pageName}",
      "pageTitle": "{pageTitle}",
      "templateFile": "page-{pageName}.php",
      "assetDir": "assets/images/{pageName}",
      "textContent": { ...from plan... }
    }`
})
```

**Wait for page-assembler.** wp-content-setup can finish later — it doesn't block visual verification.

---

## Step 4 — Visual Verification (parallel, report-only)

Spawn one `visual-verifier` per section in **report mode** (default — does NOT auto-fix):

```
Agent({
  subagent_type: "visual-verifier",
  prompt: `Verify section. Report-only mode.
    Input: {
      "sectionName": "{sectionName}",
      "pageName": "{pageName}",
      "sectionPath": "template-parts/{pageName}/{sectionName}/",
      "nodeId": "{nodeId}",
      "mode": "report",
      "siteUrl": "http://motorbiketourexpert.local",
      "pageSlug": "{pageSlug}"
    }`
})
```

**Run ALL in parallel.** Each verifier produces a code-vs-Figma diff report.

After all verifiers complete, do a **full-page final check** (main agent):

-   Section spacing between sections
-   Overall page flow
-   Single H1 confirmed
-   No Figma URLs remaining

Each verifier writes its own `DIFF.md` to `template-parts/{pageName}/{section}/DIFF.md`. Aggregate them into a single summary table grouped by section + severity. **Do NOT auto-fix.** Show the summary, then tell the user:

-   `/figma-fix-all {pageName}` — apply all pending DIFFs in parallel (with confirm gate)
-   `/fix-to-figma {section-hint}` — fix one section (auto-reads PLAN.md + DIFF.md)
-   `/figma-regen {section-hint}` — rebuild one section from scratch if it's too far off
-   Or ignore — DIFF.md persists until you fix or wipe the section

---

## Step 5 — Report

```markdown
## Build Complete: {pageName}

### Files Created ({count})

page-{pageName}.php
template-parts/{pageName}/index.php
template-parts/{pageName}/section-hero/
index.php, assets/styles.css, assets/scripts.js
...

### Assets

Downloaded: {count} images to assets/images/{pageName}/
Enqueued: import-assets/import-css-js.php updated

### Quality

PHP syntax: valid
Single H1: verified
Visual diff report: {N} sections, {total mismatch count} 🔴, {rule count} 🟡, {note count} 🟢
Auto-fix applied: NO (report-only — user must approve fixes)

### WP Setup

Page: {title} (ID: {id}, status: draft)
ACF Fields: {count} registered
Media: {count} uploaded
Menu: {updated/skipped}

### Fonts

{font}: {source} ({weights})

### Warnings

-   {any warnings from agents}

### TODOs

-   {manual action items}
```

---

## Rules

1. **PLAN.md is the contract** — follow it exactly
2. **Delegate to agents** — don't implement what agents already do
3. **Maximum parallelism** — batch independent work, only block when necessary
4. **Common components before sections** — sections may depend on them
5. **Fonts must match Figma** — check existing → Google → local → alternative
6. **Fix issues autonomously** — don't ask user, just fix and re-check
7. **Report everything** — files, assets, quality, warnings, TODOs
