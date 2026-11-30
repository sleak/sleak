<?php

namespace App\View\Components\Ui\Segment;

use App\View\Concerns\RendersSiblingView;
use Sleak\Support\AttributeFactory;
use Sleak\Support\ClassFactory;
use Illuminate\View\Component;

class Segment extends Component
{
    use RendersSiblingView;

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
     * HTML attribute string for the list that holds the pill and the options.
     */
    public string $listAttrHtml = '';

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

        /**
         * Track background: subtle (light grey, default) or page (white).
         *
         * @var string
         */
        public string $track = 'subtle',
    ) {
        $this->track = $track === 'page' ? 'page' : 'subtle';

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
        $this->listAttrHtml = $this->buildListAttributesHtml();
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

    /**
     * The track holds the background. The list inside it scrolls when the
     * options do not fit, so its edge fade stays inside the track.
     */
    protected function buildTrackAttributesHtml(): string
    {
        $classes = new ClassFactory();
        $classes->apply('inline-flex max-w-full p-1');
        $classes->apply($this->track === 'page' ? 'bg-segment-track-page' : 'bg-segment-track');
        $classes->apply($this->pill ? 'rounded-pill' : 'rounded-default');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        return $attr->get();
    }

    /**
     * Options keep their own width. resources/js/core/pill.js measures the
     * active one and sets --pill-x and --pill-w on this list.
     */
    protected function buildListAttributesHtml(): string
    {
        $classes = new ClassFactory();
        $classes->apply('relative flex min-w-0 overflow-x-auto');
        $classes->apply($this->pill ? 'rounded-pill' : 'rounded-subtle');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());
        $attr->add('data-pill-list', 'true');

        return $attr->get();
    }

    protected function buildThumbAttributesHtml(): string
    {
        $classes = new ClassFactory();
        $classes->apply(
            'pointer-events-none absolute inset-y-0 left-0 w-(--pill-w) translate-x-(--pill-x) ' .
            'opacity-0 data-ready:opacity-100 shadow-sm'
        );
        $classes->apply($this->track === 'page' ? 'bg-segment-thumb-page' : 'bg-segment-thumb');
        $classes->apply($this->pill ? 'rounded-pill' : 'rounded-subtle');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());
        // Slide and press transitions: [data-pill] in partials/_pill.css.
        $attr->add('data-pill', 'true');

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
            'relative z-10 flex min-h-0 min-w-10 shrink-0 cursor-pointer items-center justify-center text-[14px] ' .
            'font-bold leading-normal no-underline ' .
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
}
