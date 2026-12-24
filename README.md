# Page Guide for Filament

[![Latest version](https://img.shields.io/packagist/v/atendwa/filament-page-guide?label=version)](https://packagist.org/packages/atendwa/filament-page-guide)
[![Tests](https://github.com/atendwa/filament-page-guide/actions/workflows/tests.yml/badge.svg)](https://github.com/atendwa/filament-page-guide/actions/workflows/tests.yml)
[![License](https://img.shields.io/packagist/l/atendwa/filament-page-guide)](LICENSE.md)

Adds a **Guide** button to Filament pages. It opens a modal with a Blade view of yours that explains the page. The button
is hidden on pages that have no guide.

![A guide open over a Filament page](https://raw.githubusercontent.com/atendwa/filament-page-guide/develop/art/guide.jpg)

## Requirements

PHP 8.3, Laravel 12 or 13, Filament 5.

## Installation

```bash
composer require atendwa/filament-page-guide
```

Register the plugin on each panel that shows guides:

```php
use Atendwa\PageGuide\Filament\PageGuidePlugin;

$panel->plugin(PageGuidePlugin::make());
```

The stylesheet is published with Filament's own assets. If your app does not run `php artisan filament:upgrade` after
Composer updates, run `php artisan filament:assets`. A custom theme is not needed.

## Usage

Add the trait to a page, name the guide view, and put the button in the header actions:

```php
use Atendwa\PageGuide\Concerns\HasPageGuide;

class ListOrders extends ListRecords
{
    use HasPageGuide;

    public function getPageGuide(): ?string
    {
        return 'guides.orders';
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->pageGuideAction(),
            CreateAction::make(),
        ];
    }
}
```

Write the guide in `resources/views/guides/orders.blade.php`:

```blade
<x-pageguide::partials.guide title="Working with orders">
    <p>Orders appear here as soon as they are paid.</p>

    <ul>
        <li><strong>Packing:</strong> someone is preparing the parcel.</li>
    </ul>
</x-pageguide::partials.guide>
```

Headings, lists, links and tables are styled for you, in light and dark mode.

## Configuration

### Every guide

```php
PageGuidePlugin::make()
    ->footer(['Need more help?', 'support@example.com'])
    ->decoration('components.guide-artwork');
```

- `footer()`: lines shown under every guide. The first is emphasised.
- `decoration()`: a Blade component shown beside the guide on large screens. It receives a `class` that fills the space.

Both are shared by all panels. They can also be set in `config/page-guide.php`:

```bash
php artisan vendor:publish --tag=page-guide-config
```

### One page

Override these methods on the page:

| Method | Default |
|---|---|
| `pageGuideHeading()` | the page heading followed by "Guide" |
| `pageGuideIcon()` | `heroicon-o-book-open` |
| `pageGuideWidth()` | `Width::Screen` |
| `pageGuideContent()` | the view named by `getPageGuide()` |

### Labels and translations

```bash
php artisan vendor:publish --tag=page-guide-translations
```

## Testing

```bash
composer install
composer quality   # Pint, Rector, PHPStan and Pest
```

## Changelog

See [CHANGELOG.md](https://github.com/atendwa/filament-page-guide/blob/develop/CHANGELOG.md).

## License

MIT. See [LICENSE.md](https://github.com/atendwa/filament-page-guide/blob/develop/LICENSE.md).
