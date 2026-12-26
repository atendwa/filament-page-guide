<?php

declare(strict_types=1);

use Atendwa\PageGuide\Filament\PageGuidePlugin;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Support\Facades\View;

function guideOn(string $panel, PageGuidePlugin $plugin): string
{
    Filament::setCurrentPanel(Panel::make()->id($panel)->plugin($plugin));

    return View::file(__DIR__ . '/../views/widgets.blade.php')->render();
}

it('renders the guide body and title without a footer or decoration by default', function (): void {
    expect(View::file(__DIR__ . '/../views/widgets.blade.php')->render())->toContain('Using widgets')
        ->toContain('Widgets show one number each.')
        ->not->toContain('data-test="decoration"')
        ->not->toContain('italic flex-shrink-0');
});

it('shows the footer lines and decoration of the plugin', function (): void {
    $plugin = PageGuidePlugin::make()
        ->footer(['Kind regards,', null, '', 'help@example.test'])
        ->decoration('guides::decoration');

    expect(guideOn('admin', $plugin))->toContain('Kind regards,')
        ->toContain('data-test="decoration"')
        ->toContain('help@example.test');
});

it('keeps the settings of two panels apart', function (): void {
    $office = PageGuidePlugin::make()->footer(['The office'])->decoration('guides::decoration');
    $shop = PageGuidePlugin::make()->footer(['The shop']);

    expect(guideOn('office', $office))->toContain('The office')->toContain('data-test="decoration"')
        ->and(guideOn('shop', $shop))->toContain('The shop')
        ->not->toContain('The office')
        ->not->toContain('data-test="decoration"')
        ->and(guideOn('office', $office))->toContain('The office');
});

it('adds up what is set when another plugin already registered it on the panel', function (): void {
    $panel = Panel::make()->id('admin')
        ->plugin(PageGuidePlugin::make()->footer(['First'])->decoration('guides::decoration'))
        ->plugin(PageGuidePlugin::make()->footer(['Second']));

    Filament::setCurrentPanel($panel);

    expect(View::file(__DIR__ . '/../views/widgets.blade.php')->render())->toContain('Second')
        ->toContain('data-test="decoration"')
        ->not->toContain('First');
});

it('uses the config for what the plugin does not set', function (): void {
    config()->set('page-guide', ['footer' => ['From the config'], 'decoration' => 'guides::decoration']);

    expect(guideOn('admin', PageGuidePlugin::make()))->toContain('From the config')
        ->toContain('data-test="decoration"')
        ->and(guideOn('admin', PageGuidePlugin::make()->footer([])->decoration(null)))
        ->not->toContain('From the config')
        ->not->toContain('data-test="decoration"');
});
