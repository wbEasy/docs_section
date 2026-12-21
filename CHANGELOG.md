# Documentation (docs_section) — Changelog

All notable changes to `modules/docs_section` are documented here.
Format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

---

## [1.2.0] - 2026-12-21

### Added
- `search_index.php`: the text of a section is indexed by WBCE Search. A section hidden on the
  website is not indexed (the page stays findable by its title).

### Fixed
- A toggle saved with the "Open when the page loads" checkbox of the editor (`<details … open>`) now
  starts open on the published page. The page used to remove `open` from every toggle. Toggles that an
  older editor saved open before that checkbox existed start open now as well; untick the box and save.
  The checkbox itself comes with tiptap_editor 1.2.0 (1.1.0 still works, it just has no checkbox).
- Saving the settings (lock editing, only I can edit, hide on the website) now touches the
  section, so WBCE Search re-indexes it at once — hiding a section removes its text from the
  search index.

## [1.1.0] - 2026-12-20

First release in its own repository. The module existed before as 1.0.0 inside a WBCE
installation; this version upgrades it (no database change).

### Added
- `precheck.php`: requires WBCE 1.7.0, PHP 8.1 and **tiptap_editor 1.1.0** — install or update
  the editor module first.
- File header (package, author, copyright, license, link, requirements) in every PHP and JS file.
- README and CHANGELOG.

### Changed
- The published page and the preview get the prose stylesheet and scripts through
  `tiptap_frontend_assets()`, so a template's own `prose.css` / `prose_overrides.css`
  apply. Toggles that an older editor saved open start closed.

## [1.0.0]

The original version, with: a documentation section edited with the TipTap Editor and saved as
HTML; settings for the author (lock editing, "only I can edit", hide on the website); a version
history with up to ten versions per section and restore; AjaxSave (Ctrl+S).
