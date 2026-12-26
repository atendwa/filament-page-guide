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

## Footer and decoration are shared

```codebook
show: src/Filament/PageGuidePlugin.php#PageGuidePlugin.footer
focus: config([
```

The plugin writes into the configuration, not into itself. With two panels, both write the same setting and **the last one wins for both**. A footer
for each panel would need another way to store it.

```quiz
ask: Two panels each call `footer()` with their own text. What do people see?
right: The same footer in both panels: the one that was set last
wrong: Each panel shows its own footer
wrong: Both texts, one under the other
why: The text goes into the setting `page-guide.footer`, and there is only one.
```
