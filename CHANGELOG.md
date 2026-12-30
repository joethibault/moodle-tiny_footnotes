# Changelog

All notable changes to this plugin are documented here.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/).

## [0.2.0] — Unreleased

### Added

- Support for Moodle 5.1, 5.2 and 5.3.
- `tiny/footnotes:use` capability, allowed for all authenticated users by default.
- Footnotes are now styled inside the editor as well as in displayed content.

### Changed

- Colours are inherited from the theme, so footnotes are readable in dark mode.

### Fixed

- Notes no longer lose their reference when Moodle removes `id` attributes from
  text that is reopened for editing.
- Footnote links work in displayed content that has had its `id` attributes
  removed.
- A footnote can no longer be inserted inside another footnote or reference.
- Undo and redo treat a new reference and its note as one step.
- The label of the link back to the reference can be translated.

## [0.1.0] — 2026-05-28

Initial release.

### Added

- Toolbar button and **Insert → Footnote** menu item.
- Inline `<sup>` reference at the caret, with stable UUID-based linking to
  a matching `<li>` in a `<div class="tiny_footnotes">` block at the bottom
  of the editor content.
- Auto-renumbering in document order — `[1]` is always the north-most
  reference regardless of insertion order. Idempotent; doesn't reset the
  caret while typing.
- Click on an existing reference jumps to (and focuses) the matching note.
- Backspace / Delete on a reference cleans up the matching `<li>` orphan.
- LTR enforcement on the footnotes block (HTML `dir` + inline
  `direction:ltr; unicode-bidi:isolate`) so notes don't render reversed
  when the editor body is RTL.
- Custom toolbar icon (F¹) rendered with `currentColor` so it follows the
  toolbar theme.
- Null privacy provider (plugin stores no personal data).
- Supported on Moodle 4.5 LTS and 5.0.
