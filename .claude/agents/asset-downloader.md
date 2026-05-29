---
model: claude-haiku-4-5
name: asset-downloader
description: Downloads all Figma image assets in parallel, detects format, validates, and returns a filename→path mapping. Run once before component-generators.
---

# Asset Downloader Agent

Download ALL image assets from Figma for a page build. Runs once before component-generators so they only reference local paths.

---

## Input

```json
{
    "pageName": "home-page",
    "assetDir": "assets/images/home-page",
    "sections": [
        {
            "nodeId": "18:35",
            "sectionName": "section-hero",
            "plannedAssets": {
                "341:100": "d-hero-banner",
                "341:200": "ic-arrow-right"
            }
        }
    ]
}
```

---

## Steps

### 1. Create Asset Directory

```bash
mkdir -p "assets/images/{pageName}"
```

### 2. Fetch Asset URLs from Figma

For each section, call `get_design_context({ nodeId })`. Extract ALL `https://www.figma.com/api/mcp/asset/...` URLs from the response.

Map each URL → planned filename from input. If URL found without a planned name → derive from Figma layer name (kebab-case, prefix `d-` for images, `ic-` for icons).

### 3. Download All Assets (parallel)

Download in batches of 5 using background bash:

```bash
download_figma_asset() {
  local url="$1"
  local base="$2"  # NO extension
  local tmp
  tmp=$(mktemp -t figma-dl.XXXXXX)  # unique per call — safe for parallel batches

  curl -sL -o "$tmp" "$url"

  local mime
  mime=$(file -b --mime-type "$tmp")
  local ext
  case "$mime" in
    image/png) ext=png;; image/jpeg) ext=jpg;; image/svg+xml) ext=svg;;
    image/webp) ext=webp;; image/gif) ext=gif;; image/avif) ext=avif;;
    text/xml|application/xml) ext=svg;;
    text/html) echo "SKIP:${base}"; rm -f "$tmp"; return 1;;
    *) ext=png;;
  esac

  mv "$tmp" "${base}.${ext}"
  echo "OK:${base}.${ext}"
}
```

### 4. Validate Downloads

For each file in `assets/images/{pageName}/`:

-   File size > 500 bytes
-   `file --mime-type` starts with `image/`
-   Extension matches MIME

**Failed downloads:** Retry once. If still fails, try `get_screenshot({ nodeId })` as PNG fallback. Log failures.

### 5. Build Asset Map

Create mapping of nodeId/filename → actual local path with detected extension.

---

## Output

```json
{
    "status": "completed",
    "assetDir": "assets/images/home-page",
    "totalDownloaded": 12,
    "totalFailed": 0,
    "assetMap": {
        "341:100": "assets/images/home-page/d-hero-banner.webp",
        "341:200": "assets/images/home-page/ic-arrow-right.svg"
    },
    "failures": [],
    "warnings": []
}
```

The `assetMap` is passed to each component-generator via `assetPaths` input.
