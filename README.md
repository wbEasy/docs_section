# Documentation (docs_section)

A page section for simple documentation, written with the
[TipTap Editor](https://github.com/wbEasy/tiptap_editor). It can be used for internal
documentation that never reaches the website, and it can be locked so that nobody but its
author may change it.

---

## Features

- **Rich text, as in the TipTap Editor.** Headings, lists, code blocks with syntax
  highlighting, callouts, toggles, file and page trees, images. The section is saved as plain
  HTML.
- **Hide from the website.** A section can be kept out of the public page, so it is
  documentation for editors only.
- **Edit protection.** The author — the user who added the section — can lock it for
  everybody, or make it editable by the author only. The super admin (user 1) always counts as
  the author. Everybody else sees the content as a preview with a short note.
- **Version history.** Every save keeps the new text as a version, up to ten per section. The
  author can restore an older one; the text it replaces is saved as a version first, so nothing
  is lost.
- **AjaxSave.** Tick the box next to the save buttons (or press Ctrl+S) to save without
  reloading the page.
- **Published like the rest of the site.** The page shows the content inside `.wbce-prose`,
  styled by the editor module's `prose.css` — or by the template's own, see below.

## Requirements

| What            | Version             |
|-----------------|---------------------|
| WBCE CMS        | 1.7.0 or newer      |
| PHP             | 8.1 or newer        |
| tiptap_editor   | 1.1.0 or newer      |

`precheck.php` makes the installer refuse the module when one of them is missing.

tiptap_editor 1.2.0 or newer is recommended: its toggles have an "Open when the page loads" checkbox,
which this module now respects on the published page.

## Installation

1. Install the **tiptap_editor** module first
   (https://github.com/wbEasy/tiptap_editor/releases/latest).
2. Upload this module (a zip of the `docs_section` folder) under
   **Admin-Tools → Addons → Install**, or put the folder into `modules/` and use
   **Reload**.
3. Add a section of type **Documentation** to a page.

The module creates two tables, `mod_docs_section` and `mod_docs_section_versions`, and drops
them again when it is uninstalled.

## Using it

In the backend the section shows the editor. Below it:

- **Save** / **Save & Back** save the text; the cog opens the settings, the clock the version
  history (both for the author only).
- **Lock editing** — nobody can change the content until the author unlocks it.
- **Only I can edit** — other editors see a notice and a preview instead of the editor.
- **Hide on the website** — the section is not part of the public page.

## Styling the published page

The content is wrapped in `<div class="wbce-prose">` and the stylesheet comes from the
tiptap_editor module. To change how it looks without touching the module, put files into the
template that is in use:

- `templates/<template>/modules/tiptap_editor/prose.css` replaces the module's `prose.css`.
- `templates/<template>/modules/tiptap_editor/prose_overrides.css` is loaded after it.

See the tiptap_editor README for details.

## Files

| File                  | Purpose                                                    |
|-----------------------|------------------------------------------------------------|
| `info.php`            | Module information                                         |
| `precheck.php`        | Requirements checked by the installer                      |
| `install.php`, `install_struct.sql`, `upgrade.php`, `uninstall.php` | Tables and lifecycle |
| `add.php`, `delete.php` | Section created / removed                                |
| `modify.php`          | Backend view: editor, settings, history                    |
| `view.php`            | Frontend output                                            |
| `save.php`, `ajax_save.php`, `ajax_save.js` | Saving (form and AjaxSave)            |
| `restore.php`         | Restores a version from the history                        |
| `version_helper.php`  | Stores versions, keeps the latest ten                      |
| `prose_helper.php`    | Loads the editor module's prose styles and scripts         |
| `search_index.php`    | Tells WBCE Search what to index (the text, not when hidden) |

## Search

With WBCE Search (WBCE 1.7) the text of a section is found: `search_index.php` hands it
over as one row of the page. A section set to **hide on the website** is not indexed
(only the page title stays findable), because WBCE Search checks the rights of the page
and would otherwise show its text in the hits. Saving the text or the settings touches the
section, so the index follows without a rebuild; text written by other means needs
"Update changed" in the WBCE Search admin tool.

## Known limits

- The backend texts (settings, history, notices) are in German only; the module has no
  `languages/` folder yet.

## License

GNU GPL v2, see `LICENSE`. © 2026 Christian M. Stefan — https://www.wbEasy.de
