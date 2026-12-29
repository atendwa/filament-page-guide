# atendwa/filament-page-guide

[![PHP](https://img.shields.io/packagist/dependency-v/atendwa/filament-page-guide/php?label=php&color=777BB4)](https://packagist.org/packages/atendwa/filament-page-guide)
[![Laravel](https://img.shields.io/packagist/dependency-v/atendwa/filament-page-guide/illuminate%2Fsupport?label=laravel&color=FF2D20)](https://packagist.org/packages/atendwa/filament-page-guide)
[![Filament](https://img.shields.io/packagist/dependency-v/atendwa/filament-page-guide/filament%2Ffilament?label=filament&color=FDAE4B)](https://packagist.org/packages/atendwa/filament-page-guide)
[![Release](https://img.shields.io/packagist/v/atendwa/filament-page-guide?label=release&color=007EC6)](https://packagist.org/packages/atendwa/filament-page-guide)
[![License](https://img.shields.io/packagist/l/atendwa/filament-page-guide?label=license&color=97CA00)](https://github.com/atendwa/filament-page-guide/blob/develop/LICENSE.md)
[![Tests](https://github.com/atendwa/filament-page-guide/actions/workflows/tests.yml/badge.svg?branch=develop)](https://github.com/atendwa/filament-page-guide/actions/workflows/tests.yml)
[![Quality](https://github.com/atendwa/filament-page-guide/actions/workflows/quality.yml/badge.svg?branch=develop)](https://github.com/atendwa/filament-page-guide/actions/workflows/quality.yml)

Adds a Guide button to Filament pages, which opens a Blade view of yours that explains the page. Pages without a guide show no button.

<img class="filament-hidden" src="https://raw.githubusercontent.com/atendwa/filament-page-guide/develop/art/cover.jpg" alt="Page Guide for Filament">

![A guide open over a Filament page](https://raw.githubusercontent.com/atendwa/filament-page-guide/develop/art/guide.jpg)

## Requirements

- PHP 8.3 or newer
- Laravel 12 or 13
- Filament 5.12.1 or newer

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

## Configuration

Nothing has to be set. The plugin can add two things to every guide of its panel:

```php
PageGuidePlugin::make()
    ->footer(['Need more help?', 'support@example.com'])
    ->decoration('components.guide-artwork');
```

- `footer()`: lines shown under every guide. The first is emphasised.
- `decoration()`: a Blade component shown beside the guide on large screens. It receives a `class` that fills the space.

`config/page-guide.php` sets both for panels whose plugin does not:

```bash
php artisan vendor:publish --tag=page-guide-config
```

### Labels and translations

```bash
php artisan vendor:publish --tag=page-guide-translations
```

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

No button? Then the view that `getPageGuide()` names does not exist. `isMissingPageGuide()` tells you in a test.

### Change one page

Override these methods on the page:

| Method | Default |
|---|---|
| `pageGuideHeading()` | the page heading followed by "Guide" |
| `pageGuideIcon()` | `heroicon-o-book-open`, on the button and in the modal |
| `pageGuideWidth()` | `Width::Screen` |
| `pageGuideContent()` | the view named by `getPageGuide()` |

## Testing

```bash
composer install
composer quality
```

How it works inside is in the [Codebook](https://github.com/atendwa/filament-page-guide/tree/develop/.codebook/chapters).

## Changelog

See [CHANGELOG.md](https://github.com/atendwa/filament-page-guide/blob/develop/CHANGELOG.md).

## License

MIT. See [LICENSE.md](https://github.com/atendwa/filament-page-guide/blob/develop/LICENSE.md).
