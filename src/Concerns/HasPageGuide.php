<?php

declare(strict_types=1);

namespace Atendwa\PageGuide\Concerns;

use Filament\Actions\Action;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\View;
use Throwable;

trait HasPageGuide
{
    public function getPageGuide(): ?string
    {
        return null;
    }

    public function pageGuideContent(): ViewContract|string|null|Htmlable
    {
        return $this->resolvePageGuideView();
    }

    public function pageGuideHeading(): string
    {
        $heading = $this->getHeading();

        $title = $heading instanceof Htmlable ? strip_tags($heading->toHtml()) : $heading;

        return __('page-guide::page-guide.heading', ['page' => $title]);
    }

    public function pageGuideIcon(): string
    {
        return 'heroicon-o-book-open';
    }

    public function pageGuideWidth(): Width|string
    {
        return Width::Screen;
    }

    public function hasPageGuide(): bool
    {
        $name = $this->getPageGuide();

        return filled($name) && view()->exists($name);
    }

    public function isMissingPageGuide(): bool
    {
        return ! $this->hasPageGuide();
    }

    /**
     * @return array<int, Action>
     *
     * @throws Throwable
     */
    protected function actions(): array
    {
        return [
            $this->pageGuideAction(),
        ];
    }

    /**
     * @throws Throwable
     */
    protected function pageGuideAction(): Action
    {
        return Action::make('view-page-guide')->modalWidth($this->pageGuideWidth())
            ->visible($this->hasPageGuide())->icon('heroicon-o-book-open')
            ->modalHeading($this->pageGuideHeading())->color('gray')
            ->modalSubmitAction(action: false)->modalIconColor('info')
            ->modalContent(fn () => $this->pageGuideContent())->modal()
            ->label(__('page-guide::page-guide.button'))->modalIcon($this->pageGuideIcon())
            ->modalCancelAction(fn (Action $action): Action => $action
                ->extraAttributes(['class' => 'guide-close-btn'])
                ->icon('heroicon-o-x-mark')
                ->label(__('page-guide::page-guide.close'))
            );
    }

    protected function resolvePageGuideView(): ?ViewContract
    {
        if ($this->isMissingPageGuide()) {
            return null;
        }

        return View::file(View::getFinder()->find((string) $this->getPageGuide()));
    }
}
