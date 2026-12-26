<?php

declare(strict_types=1);

namespace Atendwa\PageGuide\Tests\Fixtures;

use Atendwa\PageGuide\Filament\PageGuidePlugin;
use Filament\Panel;
use Filament\PanelProvider;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Override;

final class OfficePanel extends PanelProvider
{
    #[Override]
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('office')
            ->path('office')
            ->pages([OrdersPage::class, HelpPage::class])
            ->plugin(PageGuidePlugin::make()->footer(['The office']))
            ->middleware([StartSession::class, ShareErrorsFromSession::class]);
    }
}
