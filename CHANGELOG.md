# Changelog

## 2.1.0 (2026-12-25)

- The package ships the CSS its guides need, so they look right in a panel without a custom theme. An application's own theme
  still takes precedence.
- Labels can be translated, and `pageGuideWidth()` changes the modal's width.
- The config and translations can be published.
- The README shows the button in `getHeaderActions()`. The trait's `actions()` method, which it used to point to, is not
  called by Filament.

## 2.0.0 (2026-12-11)

- Breaking: `getPageGuideContent()`, `getPageGuideHeading()` and `getPageGuideIcon()` are `pageGuideContent()`,
  `pageGuideHeading()` and `pageGuideIcon()`. A page that overrides one of them renames its override. `getPageGuide()`
  keeps its name.

## 1.0.0 (2026-11-11)

- First release: `HasPageGuide` trait, guide modal action, `<x-pageguide::partials.guide>` component, optional footer and
  decoration set on the plugin.
