# Documentation (docs_section) — Changelog

All notable changes to `modules/docs_section` are documented here.
Format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

---

## [1.0.0] - 2026-12-20

First release in its own repository (the module existed before in a WBCE installation).

### Added
- Documentation section edited with the TipTap Editor, saved as HTML.
- Settings for the author: lock editing, "only I can edit", hide on the website.
- Version history with up to ten versions per section and restore.
- AjaxSave (Ctrl+S) without reloading the page.
- `precheck.php`: requires WBCE 1.7.0, PHP 8.1 and tiptap_editor 1.1.0.
- File header (package, author, copyright, license, link, requirements) in every PHP and JS file.

### Changed
- The published page and the preview get the prose stylesheet and scripts through
  `tiptap_frontend_assets()`, so a template's own `prose.css` / `prose_overrides.css`
  apply. Toggles that an older editor saved open start closed.
