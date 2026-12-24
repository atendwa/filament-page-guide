<?php

declare(strict_types=1);

namespace Atendwa\PageGuide\Tests\Fixtures;

use Atendwa\PageGuide\Concerns\HasPageGuide;
use Filament\Actions\Action;
use Filament\Pages\Page;

final class OrdersPage extends Page
{
    use HasPageGuide;

    public string $guide = 'guides::widgets';

    protected static ?string $title = 'Orders';

    public function getPageGuide(): string
    {
        return $this->guide;
    }

    /**
     * @return array<int, Action>
     */
    protected function getHeaderActions(): array
    {
        return [$this->pageGuideAction()];
    }
}
