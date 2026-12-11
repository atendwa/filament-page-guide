# Changelog

## Unreleased (2.0.0)

- Breaking: `getPageGuideContent()`, `getPageGuideHeading()` and `getPageGuideIcon()` are `pageGuideContent()`,
  `pageGuideHeading()` and `pageGuideIcon()`. A page that overrides one of them renames its override. `getPageGuide()`
  keeps its name.

## 1.0.0 (2026-11-11)

- First release: `HasPageGuide` trait, guide modal action, `<x-pageguide::partials.guide>` component, optional footer and
  decoration set on the plugin.
