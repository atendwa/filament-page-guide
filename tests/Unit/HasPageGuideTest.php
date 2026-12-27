<?php

declare(strict_types=1);

use Atendwa\PageGuide\Concerns\HasPageGuide;
use Atendwa\PageGuide\Tests\Fixtures\GuidedPage;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

$makePage = fn (?string $guide): object => new readonly class($guide)
{
    use HasPageGuide;

    public function __construct(private ?string $guide, private string|Htmlable $heading = 'Widgets') {}

    public function getPageGuide(): ?string
    {
        return $this->guide;
    }

    public function getHeading(): string|Htmlable
    {
        return $this->heading;
    }
};

it('reports no guide when none is set', function () use ($makePage): void {
    $page = $makePage(null);

    expect($page->hasPageGuide())->toBeFalse()
        ->and($page->pageGuideContent())->toBeNull();
});

it('reports no guide when the configured view does not exist', function () use ($makePage): void {
    $page = $makePage('guides::does-not-exist');

    expect($page->hasPageGuide())->toBeFalse()
        ->and($page->pageGuideContent())->toBeNull();
});

it('derives the guide heading from the page heading', function () use ($makePage): void {
    expect($makePage('guides::widgets')->pageGuideHeading())->toBe('Widgets Guide');
});

it('reads an HTML page heading as plain text', function (): void {
    $page = (new GuidedPage(
        'guides::widgets',
        new HtmlString('<span>Widgets</span>'),
    ));

    expect($page->pageGuideHeading())->toBe('Widgets Guide');
});

it('keeps markup typed into a page heading as text', function (): void {
    $page = new GuidedPage('guides::widgets', '<img src=x onerror=alert(1)>');

    expect(e($page->pageGuideHeading()))->not->toContain('<img');
});

it('says a page without a guide view is missing its guide', function (): void {
    expect((new GuidedPage(null, 'Widgets'))->isMissingPageGuide())->toBeTrue()
        ->and((new GuidedPage('guides::nope', 'Widgets'))->isMissingPageGuide())->toBeTrue()
        ->and((new GuidedPage('guides::widgets', 'Widgets'))->isMissingPageGuide())->toBeFalse();
});
