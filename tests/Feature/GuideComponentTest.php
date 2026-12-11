<?php

declare(strict_types=1);

use Atendwa\PageGuide\Filament\PageGuidePlugin;
use Illuminate\Support\Facades\View;

it('renders the guide body and title without a footer or decoration by default', function (): void {
    $html = View::file(__DIR__ . '/../views/widgets.blade.php')->render();

    expect($html)->toContain('Using widgets')
        ->toContain('Widgets show one number each.')
        ->not->toContain('data-test="decoration"')
        ->not->toContain('italic flex-shrink-0');
});

it('shows the footer lines and decoration the application configures', function (): void {
    PageGuidePlugin::make()
        ->footer(['Kind regards,', null, 'help@example.test'])
        ->decoration('guides::decoration');

    $html = View::file(__DIR__ . '/../views/widgets.blade.php')->render();

    expect($html)->toContain('Kind regards,')
        ->toContain('data-test="decoration"')
        ->toContain('help@example.test');
});
