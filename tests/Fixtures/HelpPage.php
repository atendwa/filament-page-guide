<?php

declare(strict_types=1);

namespace Atendwa\PageGuide\Tests\Fixtures;

use Atendwa\PageGuide\Concerns\HasPageGuide;
use Filament\Pages\Page;
use Throwable;

final class HelpPage extends Page
{
    use HasPageGuide;

    protected static ?string $title = 'Help';

    /**
     * @throws Throwable
     */
    protected function getHeaderActions(): array
    {
        return $this->actions();
    }
}
