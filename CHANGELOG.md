# Changelog

## 1.0.19 (unreleased)

### Fixed
- Moving or creating a node on the top level of the tree: jsTree sends `parent = "#"`, which was stored
  as the parent id (or the save failed silently). It now maps to `modelFirstParentId`.
- Failed move/rename no longer passes silently: the server answers `{"status": 0, "error": …}` (rename
  used to print the raw validation errors), the browser shows the message and reloads the tree so it
  shows the stored state.
- Context menu "edit" loaded the form into `.result` instead of `.jstree-result`.
- `JsTreeAsset` loaded jsTree from `@vendor/vakata/jstree/dist`, while `composer.json` (since 1.0.18)
  requires `bower-asset/jstree`. It now uses `@bower/jstree/dist` and falls back to the vakata copy
  when that is the one installed.
- Default icons used Glyphicons (not part of Bootstrap 4/5) and stayed empty; they are now
  Font Awesome classes (`fa-solid …`, `fa-regular …`). Configured icons are unchanged.
- Messages: "Löschen? Sind Sie sicher?" (typo), new node is called "Neuer Eintrag".

### Added
- `confirmUnsaved` (default `false`): asks before a click on another node replaces a
  `form.jstree-form` with unsaved changes. Editors that fire no input/change events (e.g. CKEditor)
  call `jstreeSetDirty(true)`.
- `scrollTopOnLoad` (default `false`): scrolls to the top after a node was loaded into the result div.
- Messages `savefailed` and `unsaved` (can be overridden via `jstreeMsg`).

Both new options are off by default – existing trees behave as before.

## 1.0.18
- Documentation, `composer.json`: `bower-asset/jstree` instead of `vakata/jstree`.

## 1.0.17
- Last version before this changelog.
