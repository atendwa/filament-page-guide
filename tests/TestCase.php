<?php

declare(strict_types=1);

namespace Atendwa\PageGuide\Tests;

use Atendwa\PageGuide\PageGuideServiceProvider;
use Atendwa\PageGuide\Tests\Fixtures\OfficePanel;
use Atendwa\PageGuide\Tests\Fixtures\ShopPanel;
use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Testing\PendingCommand;
use Livewire\LivewireServiceProvider;
use LogicException;
use Orchestra\Testbench\TestCase as Orchestra;
use Override;
use RuntimeException;
use RyanChandler\BladeCaptureDirective\BladeCaptureDirectiveServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * @throws RuntimeException
     */
    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('app.key', 'base64:' . base64_encode(str_repeat('a', 32)));

        Blade::anonymousComponentPath(__DIR__ . '/views', 'guides');
        View::addNamespace('guides', __DIR__ . '/views');
    }

    /**
     * @param  array<array-key, mixed>  $parameters
     *
     * @throws LogicException
     */
    public function artisan($command, $parameters = []): PendingCommand
    {
        $pending = parent::artisan($command, $parameters);

        return $pending instanceof PendingCommand ? $pending : throw new LogicException('Expected a pending command.');
    }

    #[Override]
    protected function getPackageProviders($app): array
    {
        return [
            BladeCaptureDirectiveServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            NotificationsServiceProvider::class,
            BladeIconsServiceProvider::class,
            InfolistsServiceProvider::class,
            PageGuideServiceProvider::class,
            FilamentServiceProvider::class,
            SupportServiceProvider::class,
            SchemasServiceProvider::class,
            ActionsServiceProvider::class,
            WidgetsServiceProvider::class,
            TablesServiceProvider::class,
            FormsServiceProvider::class,
            OfficePanel::class,
            ShopPanel::class,
            LivewireServiceProvider::class,
        ];
    }
}
