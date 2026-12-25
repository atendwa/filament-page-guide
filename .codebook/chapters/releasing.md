---
title: Releasing
summary: How a change reaches the applications that use it.
kind: reference
---

1. A branch from `develop`, and a pull request to it. CI runs the tests and `composer quality`'s checks, and PHP Insights with a minimum of 90.
2. Write what changed in `CHANGELOG.md`. Renaming a method that pages may override is a **major** version, as 2.0.0 was.
3. Merge `develop` into `main`, and push a tag such as `v2.1.0`. Packagist reads it by itself.

`composer.json` has no version. The tag decides.

## What people download

`.gitattributes` leaves out everything a user does not need: tests, pictures, the CSS source and this book. A new folder at the top must be added there, or it
ends up in every application's `vendor`.

## Undo

A release that people may have installed is never removed. Publish a higher version with the old behaviour.

## Where to continue

`PageGuidePlugin.boot` is empty because Filament demands it. A safe first task: let `pageGuideIcon()` also set the icon of the button, with a
test beside those in `tests/Feature/GuideActionTest.php`.
