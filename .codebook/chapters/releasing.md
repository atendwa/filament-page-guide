---
title: Releasing
summary: How a change reaches the applications that use it.
kind: reference
---

1. A branch from `develop`, and a pull request to it. CI runs the tests with a coverage minimum of 95 %, the checks of `composer quality`, and PHP Insights
   with a minimum of 90.
2. Write what changed under `Unreleased` in `CHANGELOG.md`. Renaming a method that pages may override is a **major** version, as 2.0.0 was.
3. When it is time to release, rename `Unreleased` to `[2.3.0] - 2027-01-31`, with the right version and date, and merge `develop` into `main`.
   `.github/workflows/release.yml` then makes the tag and the release. Packagist reads the tag by itself.

Merge every branch of the release into `develop` first: merging into `main` without a new version releases nothing. GitHub allows only merge commits here,
because a squash makes the next release conflict with itself.

The tests run on Laravel 13 with PHP 8.4, and on Laravel 12 with PHP 8.3 and Pest 4, because Pest 5 does not install next to Laravel 12.

`composer.json` has no version. The tag decides.

## What people download

`.gitattributes` leaves out everything a user does not need: tests, pictures, the CSS source and this book. A new folder at the top must be added there, or it
ends up in every application's `vendor`.

## Undo

A release that people may have installed is never removed. Publish a higher version with the old behaviour.

## Where to continue

`PageGuidePlugin.boot` is empty because Filament demands it. A safe first task: a translation in `resources/lang`, beside `en`.
