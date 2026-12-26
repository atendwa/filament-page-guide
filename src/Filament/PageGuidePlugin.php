<?php

declare(strict_types=1);

namespace Atendwa\PageGuide\Filament;

use Filament\Contracts\Plugin;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;

class PageGuidePlugin implements Plugin
{
    private const string ID = 'page-guide';

    private const string PACKAGE = 'atendwa/filament-page-guide';

    /**
     * @var array<string, mixed>
     */
    private array $settings = [];

    public function getId(): string
    {
        return self::ID;
    }

    public static function make(): self
    {
        return new self;
    }

    public static function setting(string $key): mixed
    {
        $settings = self::settingsOf(Filament::getCurrentPanel());

        return array_key_exists($key, $settings) ? $settings[$key] : config("page-guide.{$key}");
    }

    /**
     * @param  array<int, mixed>  $lines
     */
    public function footer(array $lines): self
    {
        $footer = array_filter(
            $lines,
            fn (mixed $line): bool => is_string($line) && $line !== '',
        );

        $this->settings['footer'] = array_values($footer);

        return $this;
    }

    public function decoration(?string $component): self
    {
        $this->settings['decoration'] = $component;

        return $this;
    }

    public function register(Panel $panel): void
    {
        $this->settings += self::settingsOf($panel);

        if (filled(FilamentAsset::getStyles([self::PACKAGE]))) {
            return;
        }

        $css = Css::make(
            'page-guide-styles',
            __DIR__ . '/../../resources/dist/page-guide.css',
        );

        FilamentAsset::register([$css], package: self::PACKAGE);
    }

    public function boot(Panel $panel): void {}

    /**
     * @return array<string, mixed>
     */
    private static function settingsOf(?Panel $panel): array
    {
        $plugin = $panel?->hasPlugin(self::ID) ? $panel->getPlugin(self::ID) : null;

        return $plugin instanceof self ? $plugin->settings : [];
    }
}
