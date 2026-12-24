<?php

declare(strict_types=1);

namespace Atendwa\PageGuide;

use Illuminate\Support\ServiceProvider;

class PageGuideServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/page-guide.php', 'page-guide');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'pageguide');
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'page-guide');

        $this->publishes([__DIR__ . '/../config/page-guide.php' => config_path('page-guide.php')], 'page-guide-config');
        $this->publishes([__DIR__ . '/../resources/lang' => lang_path('vendor/page-guide')], 'page-guide-translations');
    }
}
