# Wordpress theme for andersgoliversen.com

A minimal WordPress theme powered by Tailwind CSS. The code here is what runs on [andersgoliversen.com](https://andersgoliversen.com) and may be useful as a reference for building your own theme.

## Setup

```bash
npm install
npm run build
```

The build step compiles `src/css/theme.src.css` to `assets/css/theme.css` and minifies JavaScript. Activate the theme in the WordPress admin panel after building.

## Homepage content

Add blocks to the page selected as the static homepage to replace the default animated featured cards. Leaving that page's content empty preserves the theme's existing Art, Rock Art Research, and Diurnalis showcase. The latest-posts section remains theme-managed in either case.

## Deployment package

Run `npm run zip` to build `dist/ago-wp-theme.zip`. The archive is assembled from an explicit allowlist of deployable theme files, so source files, build tools, and dependencies are excluded.

## Versioning and releases

The theme version lives in the `Version:` header of `style.css` and follows `MAJOR.MINOR.PATCH`:

- **PATCH** (1.1.0 → 1.1.1): bug fixes and small style tweaks.
- **MINOR** (1.1.0 → 1.2.0): new features or visible design changes.
- **MAJOR** (1.1.0 → 2.0.0): changes that need content or settings to be updated on the site.

To release:

1. Bump `Version:` in `style.css` and merge it to `main`.
2. Tag that commit and push the tag: `git tag v1.2.0 && git push origin v1.2.0`.
3. The **Build** GitHub Action lints, builds, checks that the tag matches `style.css`, and publishes a GitHub release with `ago-wp-theme.zip` attached.
4. Download the zip from the release and upload it under *Appearance → Themes → Add New → Upload Theme* in WordPress.

`npm run theme-version` prints the current version. Every push and pull request also runs the lint and build, and fails if the committed files in `assets/` are out of date with the sources.

## Security conventions

- Every PHP file starts with `defined( 'ABSPATH' ) || exit;` so direct requests to theme files exit cleanly instead of triggering PHP fatal errors.
- Do not add a top-level folder whose name starts with `page-` (for example `page-templates/`). In WordPress 4.7.0–7.1.1, `get_page_template()` builds `page-<slug>` template paths from the request without validating them. A `page-*` directory in the active theme lets that path escape the theme and include arbitrary local PHP files ([CVE-2026-87902](https://app.opencve.io/cve/CVE-2026-87902), actively exploited). Fixed in 7.1.2 and backported to older branches. Keep core patched; this rule is defense in depth.
- JSON-LD is encoded with `JSON_HEX_TAG` so post data can never close the surrounding `<script>` tag.

## About this repository

This project focuses on performance and simplicity. While it is tailored for andersgoliversen.com, other developers can explore the source to replicate aspects such as Tailwind integration, lazy-loaded images, and animated images/links/icons.
