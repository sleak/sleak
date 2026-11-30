<?php

namespace App\Styleguide;

use App\View\Components\Content\Card\Card;
use App\View\Components\Content\Image\Image;
use App\View\Components\Content\ImageCard\ImageCard;
use App\View\Components\Content\Media\Media;
use App\View\Components\Content\Video\Video;
use App\View\Components\Forms\CheckButton\CheckButton;
use App\View\Components\Forms\CheckboxRadio\CheckboxRadio;
use App\View\Components\Forms\Combobox\Combobox;
use App\View\Components\Forms\Field\Field;
use App\View\Components\Forms\Input\Input;
use App\View\Components\Forms\Select\Select;
use App\View\Components\Forms\SwitchControl\SwitchControl;
use App\View\Components\Forms\Textarea\Textarea;
use App\View\Components\Organizers\Accordion\Accordion;
use App\View\Components\Organizers\Carousel\Carousel;
use App\View\Components\Organizers\Container\Container;
use App\View\Components\Organizers\Grid\Grid;
use App\View\Components\Organizers\Section\Section;
use App\View\Components\Organizers\Tabs\Tabs;
use App\View\Components\Ui\Alert\Alert;
use App\View\Components\Ui\Button\Button;
use App\View\Components\Ui\Chip\Chip;
use App\View\Components\Ui\Dialog\Dialog;
use App\View\Components\Ui\Drawer\Drawer;
use App\View\Components\Ui\Dropdown\Dropdown;
use App\View\Components\Ui\Icon\Icon;
use App\View\Components\Ui\Link\Link;
use App\View\Components\Ui\Segment\Segment;
use App\View\Components\Ui\ThemeSwitcher\ThemeSwitcher;

class Catalog
{
    /**
     * @return list<array{id: string, label: string, entries: list<array<string, mixed>>}>
     */
    public static function groups(): array
    {
        return [
            self::group('foundations', __('Foundations', 'sleak'), [
                self::entry('colors', __('Colors', 'sleak'), __('Semantic color roles used by every component.', 'sleak'), null, 'colors'),
                self::entry('typography', __('Typography', 'sleak'), __('Heading levels, sizes, and body text.', 'sleak'), null, 'typography'),
                self::entry('icon', __('Icon', 'sleak'), __('Plain, soft, and outline icons in the shared colors.', 'sleak'), Icon::class, 'icon'),
            ]),
            self::group('actions', __('Actions', 'sleak'), [
                self::entry('button', __('Button', 'sleak'), __('Solid, outline, soft, and ghost buttons.', 'sleak'), Button::class, 'button'),
                self::entry('link', __('Link', 'sleak'), __('Text links in the shared colors.', 'sleak'), Link::class, 'link'),
                self::entry('chip', __('Chip', 'sleak'), __('Solid and soft status chips.', 'sleak'), Chip::class, 'chip'),
            ]),
            self::group('forms', __('Forms', 'sleak'), [
                self::entry('field', __('Field', 'sleak'), __('Label, hint, and error for a named control.', 'sleak'), Field::class, 'field'),
                self::entry('input', __('Input', 'sleak'), __('Single-line text, with mask and password support.', 'sleak'), Input::class, 'input'),
                self::entry('textarea', __('Textarea', 'sleak'), __('Multi-line text.', 'sleak'), Textarea::class, 'textarea'),
                self::entry('select', __('Select', 'sleak'), __('A native select.', 'sleak'), Select::class, 'select'),
                self::entry('combobox', __('Combobox', 'sleak'), __('Single and multiple selection, with optional search.', 'sleak'), Combobox::class, 'combobox'),
                self::entry('checkbox', __('Checkbox and radio', 'sleak'), __('A choice that submits with the form.', 'sleak'), CheckboxRadio::class, 'checkbox'),
                self::entry('check-button', __('Check button', 'sleak'), __('A checkbox presented as a button.', 'sleak'), CheckButton::class, 'check-button'),
                self::entry('switch', __('Switch', 'sleak'), __('An immediate on or off control. The thumb stretches while held.', 'sleak'), SwitchControl::class, 'switch'),
                self::entry('segment', __('Segment', 'sleak'), __('A small set of options with a sliding thumb.', 'sleak'), Segment::class, 'segment'),
                self::entry('theme-switcher', __('Theme switcher', 'sleak'), __('Light, dark, and system theme with a sliding brand pill.', 'sleak'), ThemeSwitcher::class, 'theme-switcher'),
                self::entry('form', __('Form', 'sleak'), __('Fields composed the way the contact form does it.', 'sleak'), null, 'form'),
            ]),
            self::group('overlays', __('Overlays', 'sleak'), [
                self::entry('dialog', __('Dialog', 'sleak'), __('A modal dialog.', 'sleak'), Dialog::class, 'dialog'),
                self::entry('drawer', __('Drawer', 'sleak'), __('A panel that slides in from the edge.', 'sleak'), Drawer::class, 'drawer'),
                self::entry('dropdown', __('Dropdown', 'sleak'), __('A menu anchored to a trigger.', 'sleak'), Dropdown::class, 'dropdown'),
            ]),
            self::group('disclosure', __('Disclosure', 'sleak'), [
                self::entry('accordion', __('Accordion', 'sleak'), __('Stacked disclosures.', 'sleak'), Accordion::class, 'accordion'),
                self::entry('tabs', __('Tabs', 'sleak'), __('One visible panel at a time.', 'sleak'), Tabs::class, 'tabs'),
            ]),
            self::group('feedback', __('Feedback', 'sleak'), [
                self::entry('alert', __('Alert', 'sleak'), __('Inline status for info, success, warning, and error.', 'sleak'), Alert::class, 'alert'),
            ]),
            self::group('layout', __('Layout', 'sleak'), [
                self::entry('section', __('Section', 'sleak'), __('A page band. Theme color is the surface tint.', 'sleak'), Section::class, 'section'),
                self::entry('container', __('Container', 'sleak'), __('The content width.', 'sleak'), Container::class, 'container'),
                self::entry('grid', __('Grid', 'sleak'), __('Columns that stack on small screens.', 'sleak'), Grid::class, 'grid'),
            ]),
            self::group('content', __('Content', 'sleak'), [
                self::entry('card', __('Card', 'sleak'), __('A surface for a title, text, and an optional link.', 'sleak'), Card::class, 'card'),
                self::entry('image-card', __('Image card', 'sleak'), __('A card led by an image.', 'sleak'), ImageCard::class, 'image-card'),
                self::entry('media', __('Media', 'sleak'), __('An image beside text.', 'sleak'), Media::class, 'media'),
                self::entry('video', __('Video', 'sleak'), __('A video with a play control.', 'sleak'), Video::class, 'video'),
                self::entry('carousel', __('Carousel', 'sleak'), __('A row of slides.', 'sleak'), Carousel::class, 'carousel'),
                self::entry('image', __('Image', 'sleak'), __('A picture, or a fading image slider.', 'sleak'), Image::class, 'image'),
            ]),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $entries
     * @return array{id: string, label: string, entries: list<array<string, mixed>>}
     */
    protected static function group(string $id, string $label, array $entries): array
    {
        return [
            'id' => $id,
            'label' => $label,
            'entries' => $entries,
        ];
    }

    /**
     * @param  class-string|null  $class
     * @return array<string, mixed>
     */
    protected static function entry(string $id, string $title, string $description, ?string $class, string $partial): array
    {
        return [
            'id' => $id,
            'title' => $title,
            'description' => $description,
            'class' => $class,
            'partial' => 'styleguide.sections.'.$partial,
            'examples' => self::examples($partial, $id),
            'props' => $class ? Props::for($class) : [],
        ];
    }

    /**
     * @return list<array{id: string, title: string}>
     */
    protected static function examples(string $partial, string $id): array
    {
        $path = resource_path('views/styleguide/sections/'.$partial.'.blade.php');

        if (! is_file($path)) {
            return [];
        }

        preg_match_all('/<x-ui\.heading :level="3"[^>]*\sid="([^"]+)"[^>]*>([^<]*)</', (string) file_get_contents($path), $matches, PREG_SET_ORDER);
        $examples = [];

        foreach ($matches as $match) {
            if (! str_starts_with($match[1], $id.'-')) {
                continue;
            }

            $examples[] = [
                'id' => $match[1],
                'title' => trim($match[2]),
            ];
        }

        return $examples;
    }
}
