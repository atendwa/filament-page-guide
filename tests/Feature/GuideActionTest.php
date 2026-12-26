<?php

declare(strict_types=1);

use Atendwa\PageGuide\Filament\PageGuidePlugin;
use Atendwa\PageGuide\Tests\Fixtures\OrdersPage;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Enums\Width;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;

function guideAction(OrdersPage $page): Action
{
    $actions = (new ReflectionMethod($page, 'getHeaderActions'))->invoke($page);
    $action = is_array($actions) ? $actions[0] : null;

    return $action instanceof Action ? $action : throw new RuntimeException('The page has no guide action.');
}

it('puts a Guide button in the page header that opens the guide', function (): void {
    $action = guideAction(new OrdersPage);
    $content = $action->getModalContent();

    throw_if(! $content instanceof View, RuntimeException::class, 'The guide is not a view.');

    expect($action->isVisible())->toBeTrue()
        ->and($action->getLabel())->toBe('Guide')
        ->and($action->getModalHeading())->toBe('Orders Guide')
        ->and($action->getModalWidth())->toBe(Width::Screen)
        ->and($action->getModalCancelAction()?->getLabel())->toBe('Close')
        ->and($content->render())->toContain('Widgets show one number each.');
});

it('hides the button on a page whose guide does not exist', function (): void {
    $page = new OrdersPage;
    $page->guide = 'guides::missing';

    expect(guideAction($page)->isVisible())->toBeFalse();
});

it('puts the icon of the page on the button and in the window', function (): void {
    $page = new OrdersPage;
    $page->icon = 'heroicon-o-truck';

    expect(guideAction($page)->getIcon())->toBe('heroicon-o-truck')
        ->and(guideAction($page)->getModalIcon())->toBe('heroicon-o-truck')
        ->and(guideAction(new OrdersPage)->getIcon())->toBe('heroicon-o-book-open');
});

it('uses translated labels', function (): void {
    app('translator')->addLines(['page-guide.button' => 'Guía', 'page-guide.heading' => 'Guía de :page'], 'es', 'page-guide');
    app()->setLocale('es');

    expect(guideAction(new OrdersPage)->getLabel())->toBe('Guía')
        ->and(guideAction(new OrdersPage)->getModalHeading())->toBe('Guía de Orders');
});

it('registers the stylesheet its view needs', function (): void {
    $panel = Panel::make()->id('demo')->plugin(PageGuidePlugin::make());
    Filament::registerPanel($panel);

    $style = collect(FilamentAsset::getStyles(['atendwa/filament-page-guide']))->sole();

    expect($panel->hasPlugin('page-guide'))->toBeTrue()
        ->and(File::get((string) $style->getPath()))->toContain('.prose')->toContain('.guide-modal')->not->toContain('@layer utilities{');
});
