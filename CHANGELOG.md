# Changelog

All notable changes to `atendwa/filament-page-guide` are documented here, in the form of [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [2.2.0] - 2026-12-26

### Changed

- `footer()` and `decoration()` hold for their own panel only, and win over the config. Before, the last panel decided for all. A panel that relied on
  the plugin of another panel sets its own, or uses `config/page-guide.php`.

### Fixed

- `pageGuideIcon()` also changes the icon of the button. Before, only the modal used it.
- An application with several panels loads the stylesheet once, not once for each panel.

## [2.1.0] - 2026-12-25

- The package ships the CSS its guides need, so they look right in a panel without a custom theme. An application's own theme
  still takes precedence.
- Labels can be translated, and `pageGuideWidth()` changes the modal's width.
- The config and translations can be published.
- The README shows the button in `getHeaderActions()`. The trait's `actions()` method, which it used to point to, is not
  called by Filament.

## [2.0.0] - 2026-12-11

- Breaking: `getPageGuideContent()`, `getPageGuideHeading()` and `getPageGuideIcon()` are `pageGuideContent()`,
  `pageGuideHeading()` and `pageGuideIcon()`. A page that overrides one of them renames its override. `getPageGuide()`
  keeps its name.

## [1.0.0] - 2026-11-11

- First release: `HasPageGuide` trait, guide modal action, `<x-pageguide::partials.guide>` component, optional footer and
  decoration set on the plugin.

[2.2.0]: https://github.com/atendwa/filament-page-guide/compare/v2.1.0...v2.2.0
[2.1.0]: https://github.com/atendwa/filament-page-guide/compare/v2.0.0...v2.1.0
[2.0.0]: https://github.com/atendwa/filament-page-guide/compare/v1.0.2...v2.0.0
[1.0.0]: https://github.com/atendwa/filament-page-guide/releases/tag/v1.0.0
