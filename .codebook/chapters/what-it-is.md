---
title: What it is
summary: One trait, one plugin and one Blade component.
kind: introduction
---

A page in a Filament panel can explain itself: a **Guide** button opens a text that the application wrote. The package brings the button, the
window and the look. It never brings text. For how to use it, read the README.

| You want to change | Go to |
|---|---|
| The button, the window, when it is hidden | [HasPageGuide](src/Concerns/HasPageGuide.php#HasPageGuide) |
| What an application sets once for all guides | [PageGuidePlugin](src/Filament/PageGuidePlugin.php#PageGuidePlugin) |
| The layout of a guide | `resources/views/components/partials/guide.blade.php` |
| The style | `resources/css/page-guide.css`, then build it |
| The words | `resources/lang/en/page-guide.php` |

There is no database, no route and no setting that must be made. Keep it that way: an application should be able to add and remove it in a minute.

## Run it here

```bash
composer install
npm install          # only to change the style
composer quality     # Pint, Rector, Sloppy, PHPStan and Pest
```

The tests take a few seconds and need no application. To see it on a real page, install the folder in a Filament app as a Composer `path` repository.

```list
of: packages
illuminate/support: Fixes which versions of Laravel work.
filament/filament: The button is a Filament action, and the window is its modal. A new major version of Filament means looking at everything here.
```
