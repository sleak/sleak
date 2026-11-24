<?php

namespace App\View\Components\Ui;

use Sleak\Support\AttributeFactory;
use Sleak\Support\ClassFactory;
use Illuminate\View\Component;

class Segment extends Component
{
    /**
     * @var array<int, array{label: string, href?: string|null, active?: bool}>
     */
    public array $items;

    public int $activeIndex;

    public string $size;

    public string $ariaLabel;

    /**
     * Pill shape (rounded-pill) when true; rounded-default track and rounded-subtle thumb when false.
     */
    public bool $pill;

    /**
     * True when the segments are links. The root is then a <nav>, otherwise a button group.
     */
    public bool $isNavigation = false;

    /**
     * Attributes for the root &lt;nav&gt; (merge with $attributes in the view).
     *
     * @var array<string, mixed>
     */
    public array $navAttr = [];

    /**
     * HTML attribute string for the track container.
     */
    public string $trackAttrHtml = '';

    /**
     * HTML attribute string for the sliding thumb.
     */
    public string $thumbAttrHtml = '';

    /**
     * HTML attribute string for the segments row (grid).
     */
    public string $segmentsRowAttrHtml = '';

    /**
     * Per-item data for rendering controls (label, href flags, pre-built attribute strings).
     *
     * @var array<int, array{label: string, hasHref: bool, href: string|null, linkAttrHtml: string, buttonAttrHtml: string}>
     */
    public array $preparedItems = [];

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    public function __construct(
        array $items = [],
        ?int $activeIndex = null,
        string $size = 'md',
        string $ariaLabel = '',
        bool $pill = false,
        public string $class = '',
    ) {
        $this->pill = $pill;
        $this->items = $this->normaliseItems($items);
        $this->isNavigation = collect($this->items)->contains(fn ($item) => ! empty($item['href']));
        $this->activeIndex = $activeIndex ?? $this->inferActiveIndex($this->items);

        $itemCount = count($this->items);
        if ($itemCount > 0) {
            $this->activeIndex = max(0, min($this->activeIndex, $itemCount - 1));
        }

        $this->size = $size;
        $this->ariaLabel = $ariaLabel !== ''
            ? $ariaLabel
            : __('Options', 'sleak');

        $this->navAttr = $this->buildNavAttributes();
        $this->trackAttrHtml = $this->buildTrackAttributesHtml();
        $this->thumbAttrHtml = $this->buildThumbAttributesHtml();
        $this->segmentsRowAttrHtml = $this->buildSegmentsRowAttributesHtml();
        $this->preparedItems = $this->buildPreparedItems();
    }

    /**
     * @param  array<int, array<string, mixed>>
     * @return array<int, array{label: string, href?: string|null, active?: bool}>
     */
    protected function normaliseItems(array $items): array
    {
        $out = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $label = isset($item['label']) ? (string) $item['label'] : '';
            if ($label === '') {
                continue;
            }

            $row = [
                'label' => $label,
                'href' => isset($item['href']) ? (string) $item['href'] : null,
            ];

            if (array_key_exists('active', $item)) {
                $row['active'] = (bool) $item['active'];
            }

            $out[] = $row;
        }

        return $out;
    }

    /**
     * @param  array<int, array{label: string, href?: string|null, active?: bool}>  $items
     */
    protected function inferActiveIndex(array $items): int
    {
        foreach ($items as $i => $item) {
            if (! empty($item['active'])) {
                return $i;
            }
        }

        return 0;
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildNavAttributes(): array
    {
        $classes = new ClassFactory();
        if ($this->class !== '') {
            $classes->apply($this->class);
        }

        $attr = new AttributeFactory();
        $classString = $classes->get();
        if ($classString !== '') {
            $attr->add('class', $classString);
        }

        $attr->add('aria-label', $this->ariaLabel);

        if (! $this->isNavigation) {
            $attr->add('role', 'group');
        }

        $xData = sprintf(
            'segment({ activeIndex: %d, count: %d, transitionMs: 200 })',
            $this->activeIndex,
            count($this->items)
        );
        $attr->add('x-data', $xData);

        return $attr->toArray();
    }

    protected function buildTrackAttributesHtml(): string
    {
        $classes = new ClassFactory();
        $classes->apply('relative inline-flex max-w-full border-2 border-border-strong bg-page p-0.5');
        $classes->apply($this->pill ? 'rounded-pill' : 'rounded-default');
        $classes->apply(
            'focus-within:outline-none focus-within:ring-2 focus-within:ring-brand-primary ' .
            'focus-within:ring-offset-2 ring-offset-page'
        );

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        return $attr->get();
    }

    protected function buildThumbAttributesHtml(): string
    {
        $classes = new ClassFactory();
        $classes->apply('pointer-events-none absolute inset-y-0.5 left-0.5 bg-inverse');
        $classes->apply($this->pill ? 'rounded-pill' : 'rounded-subtle');
        $classes->apply('transition-transform duration-200 ease-out motion-reduce:transition-none');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        return $attr->get();
    }

    protected function buildSegmentsRowAttributesHtml(): string
    {
        $count = count($this->items);

        $classes = new ClassFactory();
        $classes->apply('relative z-10 inline-grid min-w-0');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());
        $attr->add('style', sprintf('grid-template-columns: repeat(%d, minmax(2.5rem, 1fr));', $count));

        return $attr->get();
    }

    /**
     * @return array<int, array{label: string, hasHref: bool, href: string|null, linkAttrHtml: string, buttonAttrHtml: string}>
     */
    protected function buildPreparedItems(): array
    {
        $rows = [];

        foreach ($this->items as $index => $item) {
            $href = $item['href'] ?? null;
            $hasHref = $href !== null && $href !== '';

            $rows[] = [
                'label' => $item['label'],
                'hasHref' => $hasHref,
                'href' => $href,
                'linkAttrHtml' => $hasHref ? $this->buildSegmentLinkAttributesHtml($index, (string) $href) : '',
                'buttonAttrHtml' => $hasHref ? '' : $this->buildSegmentButtonAttributesHtml($index),
            ];
        }

        return $rows;
    }

    protected function buildSegmentLinkAttributesHtml(int $index, string $href): string
    {
        $attr = new AttributeFactory();
        $attr->add('href', $href);
        $attr->add('class', $this->buildSegmentControlClasses());
        $attr->add('data-press', 'true');
        $attr->data('segment-index', (string) $index);

        return $attr->get();
    }

    protected function buildSegmentButtonAttributesHtml(int $index): string
    {
        $attr = new AttributeFactory();
        $attr->add('type', 'button');
        $attr->add('class', $this->buildSegmentControlClasses());
        $attr->add('data-press', 'true');
        $attr->data('segment-index', (string) $index);

        return $attr->get();
    }

    protected function buildSegmentControlClasses(): string
    {
        $classes = new ClassFactory();
        $classes->apply(
            'relative z-10 flex min-h-0 min-w-0 cursor-pointer items-center justify-center text-[14px] ' .
            'font-bold leading-normal no-underline transition-colors duration-200 ' .
            'focus:outline-none focus-visible:underline focus-visible:underline-offset-4'
        );

        $sizeClasses = match ($this->size) {
            'xs' => 'px-1 py-1',
            'sm' => 'px-1 py-2',
            'md' => 'px-3 py-2.5',
            'lg' => 'px-4 py-3',
            'xl' => 'px-6 py-3.5',
            default => 'px-3 py-2.5',
        };
        $classes->apply($sizeClasses);

        return $classes->get();
    }

    public function render()
    {
        return $this->view('components.ui.segment');
    }
}
