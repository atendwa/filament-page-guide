<?php

declare(strict_types=1);

namespace Atendwa\PageGuide\Tests\Fixtures;

use Atendwa\PageGuide\Filament\PageGuidePlugin;
use Filament\Panel;
use Filament\PanelProvider;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Override;

final class ShopPanel extends PanelProvider
{
    #[Override]
    public function panel(Panel $panel): Panel
    {
        return $panel

            ->id('shop')
            ->path('shop')
            ->pages([OrdersPage::class, HelpPage::class])
            ->plugin(PageGuidePlugin::make()->footer(['The shop']))
            ->middleware([StartSession::class, ShareErrorsFromSession::class]);
    }
}
