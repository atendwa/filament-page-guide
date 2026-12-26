<?php

declare(strict_types=1);

use Atendwa\PageGuide\Tests\Fixtures\HelpPage;
use Atendwa\PageGuide\Tests\Fixtures\OrdersPage;
use Filament\Facades\Filament;
use Livewire\Livewire;
use function Pest\Laravel\get;

it('shows the button only on a page that has a guide', function (): void {
    get('/office/orders-page')->assertOk()->assertSee('Guide')->assertSee('page-guide-styles', escape: false);
    get('/office/help-page')->assertOk()->assertDontSee('view-page-guide');
});

it('opens the guide with the footer of its own panel', function (string $panel, string $footer, string $other): void {
    Filament::setCurrentPanel($panel);

    Livewire::test(OrdersPage::class)
        ->assertActionVisible('view-page-guide')
        ->mountAction('view-page-guide')
        ->assertMountedActionModalSee(['Widgets show one number each.', $footer])
        ->assertMountedActionModalDontSee($other);
})->with([
    'office' => ['office', 'The office', 'The shop'],
    'shop' => ['shop', 'The shop', 'The office'],
]);

it('has no guide until the page names one', function (): void {
    expect((new HelpPage)->getPageGuide())->toBeNull()
        ->and((new HelpPage)->pageGuideContent())->toBeNull()
        ->and((new HelpPage)->pageGuideIcon())->toBe('heroicon-o-book-open');

    Livewire::test(HelpPage::class)->assertActionHidden('view-page-guide');
});
