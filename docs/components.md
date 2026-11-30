# Components

The public controls share one vocabulary. Surfaces keep a separate tint.

## Component folders

A component owns a folder in `app/View/Components/{Category}/{Name}/`. The folder holds only the files the component needs:

```text
app/View/Components/
├── Ui/Button/Button.php                 # Parity, schema only
├── Ui/Dialog/
│   ├── Dialog.php                       # Blade component
│   ├── dialog.blade.php
│   └── dialog.js                        # Alpine, registered automatically
├── Forms/Field/
│   ├── Field.php
│   └── field.blade.php
├── Organizers/Accordion/Accordion.php   # Parity interaction, no script
└── Organizers/AccordionItem/AccordionItem.php
```

- The class is `{Name}.php` in namespace `App\View\Components\{Category}\{Name}`. Blade resolves `<x-ui.dialog>` to `Ui\Dialog`, then `Ui\Dialog\Dialog`, so tags do not change.
- Every other file is named after the tag in kebab case: `{tag}.blade.php`, `{tag}.js`, `{tag}.css`.
- A Blade component renders its sibling view with `use App\View\Concerns\RendersSiblingView;` and has no `render()` method. A Parity component finds `{name}.blade.php` next to its class without a trait.
- A `{tag}.js` file that exports `descriptor` or `descriptors` is registered with Alpine. `focus`, `mask`, and `collapse` are always available. See [alpine.md](alpine.md).
- A `{tag}.css` file is imported into `app.css` and `editor.css` by Vite, so the component looks the same on the page and in the editor. Most components need none, because Tailwind utilities live in the markup. Use one for what utilities cannot express: state selectors on data attributes (`accordion-item.css`), styling a third-party widget (`image-slider.css`). Tailwind `@apply` and theme tokens work in it.
- A child component (AccordionItem) has its own folder. Blade cannot find `Organizers\Accordion\AccordionItem` from `<x-organizers.accordion-item>`.

### Styles outside component folders

`resources/css/partials` holds styles that are not one component: WordPress content and default links and buttons (`_content.css`, `_link.css`, `_button.css`, which also give every button its arrow and external-link icon), the shared press treatment, shadows, the Parity selection rule, and the styleguide. Feature styles live in `resources/css/features`.

Every component has a folder, and `resources/views/components/` no longer exists. Do not add anonymous components there; give the component a class with `make:view-component` or `parity:make`.

Styleguide-only helpers are anonymous components in `resources/views/styleguide/`, registered with the `styleguide` prefix: `<x-styleguide::example>`.

Markup a component repeats or recurses into is a component of its own, not a partial. VerticalMenu renders `<x-navigation.vertical-menu-item>`, which renders itself for children.

A Parity component that overrides `render()` to pass extra data (Video) uses the trait's `siblingViewPath()`: `view()->file($this->siblingViewPath(), [...])`.

### Creating a component

A Parity component:

```bash
wp acorn parity:make Ui/Badge          # Ui/Badge/Badge.php
wp acorn parity:make Ui/Badge --view   # plus badge.blade.php
```

A Blade component:

```bash
wp acorn make:view-component Ui/Badge            # Badge.php + badge.blade.php
wp acorn make:view-component Ui/Panel --script   # plus panel.js (Alpine 'panel')
```

Do not use Acorn's `make:component`. It writes the old split layout. The stubs live in `stubs/component/`.

### Moving a component into its folder

The full rename table for a 3.4 site is in [migrating-to-3.5.md](migrating-to-3.5.md).

1. `git mv` the class, its view and its script into `{Category}/{Name}/`, and update the namespace.
2. Blade component: replace `render()` with `use RendersSiblingView;`.
3. Script: move it to `{tag}.js` in the folder. Move any `window.*` globals it needs out of `app.js` and into the script. Move CSS that only this component uses out of `resources/css/partials` into `{tag}.css`.
4. Update `use` statements (`App\Styleguide\Catalog`).
5. Run `composer dump-autoload -o`, `wp acorn parity:clear`, `wp acorn view:clear`, and `wp acorn parity:manifest`. Commit the manifest. The optimized classmap and the Parity schema cache both hold the old class names.

## Vocabulary

| Prop | Where | Values |
| --- | --- | --- |
| `variant` | Button, Link, Chip, Check button, Icon | Controls: `solid` (default), `outline`, `soft`, `ghost`. Icon: `plain` (default), `soft`, `outline`. |
| `color` | Button, Link, Chip, Check button, Switch, Icon | `neutral` (default), `primary`, `secondary`, `success`, `warning`, `danger`. Icon also has `page`, which paints `bg-page`. |
| `size` | Controls and icons | Component-specific. Padding and type stay on the numeric and type scales. |
| `themeColor` | Section, Card, Media, Plain card, Tabs | A surface tint (`primary`, `primary-dark`, `dark-gray`, `green`). It is not a control color. |
| `type` | Alert | `info`, `success`, `warning`, `error`. Alert is status, not a control variant. |
| `track` | Segment, Tabs, Theme switcher | `subtle` (default, light grey) or `page` (white). It sets the track background. A colored pill keeps its color. |

There are no aliases for the old names. Gutenberg blocks store `variant` and `color` directly.

Presentational components use `compose()`. Form controls stay on the constructor, because Parity reserves `$name` and a field needs that prop. Textarea is the reference for the Field contract.

## Parent and child

`boxed` and `faq` belong to `<x-organizers.accordion>`. An item reads them from the parent while it renders, through the same component stack as `@aware`. Set them on the accordion, not on each item.

The accordion block cannot use that stack. WordPress renders an item before its parent, so the block publishes `sleak/accordionBoxed` and `sleak/accordionFaq` as context, and the item render passes those values in.

`<x-forms.field>` is the other parent. Input, Textarea, Select, Combobox, Checkbox, and Switch read `fieldId`, `fieldDescribedBy`, and `fieldInvalid` with `@aware` in their views.

## Field and control

`<x-forms.field>` owns the label, hint, error, `for` / `id`, `aria-describedby`, `aria-invalid`, and the required or optional marker. When `error` is null it reads Laravel `$errors` for `name`.

Input, Textarea, Select, and Combobox do not render their own label or message. They read the field through `@aware(['fieldId', 'fieldDescribedBy', 'fieldInvalid'])`. Checkbox and radio keep an inline label. The switch tag is `<x-forms.switch-control>`.

Every control takes `name` and `disabled`. `disabled` is a real attribute. There is no `state` prop. Values are escaped with `{{ }}`. The contact form is the reference: `resources/views/forms/contactform.blade.php`.

## Segmented controls

Segment, tabs, and the theme switcher share one look: a track with no border and no focus outline, and a pill that glides to the active option with `ease-glide` (instant under reduced motion). Each option keeps its own focus indicator.

The pill is marked `[data-pill]`. `partials/_pill.css` owns its slide and scale transitions, in both `app.css` and `editor.css`. Options carry `data-press`, and `_press.css` scales the pill together with the active option while it is held, so the whole option presses, not only the label. Press stays off in the editor, where tab labels are edited in place.

Segment and tabs have options of different widths. Both put the pill and the options in a `[data-pill-list]` inside the track. `resources/js/core/pill.js` measures the active option (`aria-selected`, `aria-pressed`, or `aria-current="page"`) and sets `--pill-x` and `--pill-w` on the list. It works on the page and in the editor. The track is only as wide as its options. When they do not fit, the list scrolls sideways without a scrollbar, fades the edge with hidden options (`data-pill-fade`), and scrolls a newly active option into view. The fade is on the list, so it stays inside the track.

- Segment: a white pill.
- Tabs: the pill and the focus ring take `themeColor`. `gray` is the neutral white pill with the accent ring.
- Theme switcher: a brand pill with a white icon. Its options are equal, so the pill moves by `translateX(index * 100%)` without `pill.js`. It slides first, then the page cross-fades to the new theme.

`track="page"` swaps the grey track for a white one, for use on a grey surface. The neutral pills (segment, gray tabs) turn grey so they stay visible. Each component has its own color roles; see [design-tokens.md](design-tokens.md).

## Press

`[data-press]` is the shared press treatment. It stretches on press and settles on release. It is CSS, except the switch thumb.

It is on buttons, chips, clickable cards, image cards, linked media, the check button's visible label, the combobox trigger, and segment controls. Dropdown menus stay excluded.

## Switch

The switch is a real checkbox with `role="switch"`. The thumb is a pill (`h-6 w-8 rounded-pill`) on a `h-7 w-14` track. While the pointer or Space is held, `app/View/Components/Forms/SwitchControl/switch-control.js` stretches the thumb. On release, `animate()` from `motion` springs it across. The spring has to be interruptible, which is why this one interaction is JavaScript. The track classes are built with `Sleak\Support\ClassFactory`.

## Adding a component to the styleguide

The styleguide is `App\Styleguide`, registered from `ThemeServiceProvider`. It is not a feature.

1. Add the examples as `resources/views/styleguide/sections/{id}.blade.php`. Give each example heading `id="{id}-{slug}"`.
2. Add an entry in `App\Styleguide\Catalog`. Pass the component class when one exists. The sidebar, the page, and the props table all read that list.
3. `App\Styleguide\Props` reads the constructor (name, type, default, docblock) and, for a Parity component, the allowed values from `compose()` match cases.
