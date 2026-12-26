---
title: Traps
summary: Names that promise more than they do, and a style that must be built.
kind: reference
needs: [from-button-to-guide]
---

## actions() is not called

```codebook
show: src/Concerns/HasPageGuide.php#HasPageGuide.actions
```

Filament does not call this method. A page must put `pageGuideAction()` in its own `getHeaderActions()`. It is still there because the README used
to point to it, so pages may call it themselves.

## The icon is that of the window

`pageGuideIcon()` changes the icon in the window. The button always shows a book.

## Two spellings

Views and the component use `pageguide::`, texts and settings use `page-guide`. Applications already write both, so neither can change without a new
major version.

## The style is built by hand

`resources/dist/page-guide.css` is what applications get, and it is committed. After a change of the CSS, or of **classes in a view**, run
`npm run build` and commit the result. Nothing in CI notices when you forget: the page just misses a style.

> [!careful]
> The utilities are in the layer `components` on purpose, so that the theme of an application wins over them. In the layer `utilities` this package would
> change the look of other pages. A test looks for that.

```quiz
ask: You add a class to the guide's Blade view. It works in your app with its own theme, but not for others. Why?
right: `resources/dist/page-guide.css` was not built again
wrong: The view must be published first
wrong: The plugin is not registered on the panel
why: Your own theme happened to contain the class. Others have only the file that comes with the package.
```
