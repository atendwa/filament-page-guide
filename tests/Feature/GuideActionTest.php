<?php

declare(strict_types=1);

use Atendwa\PageGuide\Filament\PageGuidePlugin;
use Atendwa\PageGuide\Tests\Fixtures\OrdersPage;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Enums\Width;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;

beforeEach(fn () => Filament::setCurrentPanel('office'));

it('puts a Guide button in the page header that opens the guide on the whole screen', function (): void {
    Livewire::test(OrdersPage::class)
        ->assertActionHasLabel('view-page-guide', 'Guide')
        ->assertActionExists('view-page-guide', fn (Action $action): bool => $action->getModalWidth() === Width::Screen);

    Livewire::test(OrdersPage::class)
        ->mountAction('view-page-guide')
        ->assertMountedActionModalSee(['Orders Guide', 'Widgets show one number each.', 'Close']);
});

it('hides the button on a page whose guide does not exist', function (): void {
    Livewire::test(OrdersPage::class, ['guide' => 'guides::missing'])->assertActionHidden('view-page-guide');
});

it('puts the icon of the page on the button and in the window', function (): void {
    Livewire::test(OrdersPage::class)
        ->assertActionHasIcon('view-page-guide', 'heroicon-o-book-open');

    Livewire::test(OrdersPage::class, ['icon' => 'heroicon-o-truck'])
        ->assertActionHasIcon('view-page-guide', 'heroicon-o-truck')
        ->assertActionExists('view-page-guide', fn (Action $action): bool => $action->getModalIcon() === 'heroicon-o-truck');
});

it('uses translated labels', function (): void {
    app('translator')->addLines(['page-guide.button' => 'Guía', 'page-guide.heading' => 'Guía de :page'], 'es', 'page-guide');
    app()->setLocale('es');

    Livewire::test(OrdersPage::class)
        ->assertActionHasLabel('view-page-guide', 'Guía')
        ->mountAction('view-page-guide')
        ->assertMountedActionModalSee('Guía de Orders');
});

it('registers the stylesheet its view needs', function (): void {
    $panel = Panel::make()->id('demo')->plugin(PageGuidePlugin::make());
    Filament::registerPanel($panel);

    $style = collect(FilamentAsset::getStyles(['atendwa/filament-page-guide']))->sole();

    expect($panel->hasPlugin('page-guide'))->toBeTrue()
        ->and(File::get((string) $style->getPath()))->toContain('.prose')->toContain('.guide-modal')->not->toContain('@layer utilities{');
});
