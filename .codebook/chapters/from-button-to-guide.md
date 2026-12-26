---
title: From the button to the guide
summary: What happens between a page that names a view and a window that shows it.
kind: feature
needs: [what-it-is]
---

```codebook
show: src/Concerns/HasPageGuide.php#HasPageGuide.pageGuideAction
focus: visible
focus: modalContent
```

A page returns the name of a view from `getPageGuide()` and puts this action among its header actions. If the view does not exist, the button is
hidden, without an error. So "my button is missing" nearly always means a wrong view name.

The content is a function, so the guide is only rendered when somebody opens it.

## The view stands alone

```codebook
show: src/Concerns/HasPageGuide.php#HasPageGuide.resolvePageGuideView
focus: View::file
```

The view gets no data from the page. A guide that needs some overrides `pageGuideContent()` and returns its own view with data.

## Each panel has its own footer and decoration

```codebook
show: src/Filament/PageGuidePlugin.php#PageGuidePlugin.setting
focus: array_key_exists
```

The plugin keeps what it was told, and the guide asks the plugin of the current panel. Only what that plugin was never told comes from the config. So
`decoration(null)` means no decoration, also when the config has one. Never write into `config()` from the plugin: two panels would share one setting, and
the last one would win for both.

A plugin of another package may register this one on the same panel first. The later one then takes over what it does not set itself.

```quiz
ask: The config names a decoration, and a panel calls `decoration(null)`. What do people see in that panel?
right: No decoration
wrong: The decoration of the config
wrong: An error, because null is not a component
why: The plugin was told something, even if it is nothing, and that wins over the config.
```
