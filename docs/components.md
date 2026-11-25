# Components

The public controls share one vocabulary. Surfaces keep a separate tint.

## Vocabulary

| Prop | Where | Values |
| --- | --- | --- |
| `variant` | Button, Link, Chip, Check button, Icon | Controls: `solid` (default), `outline`, `soft`, `ghost`. Icon: `plain` (default), `soft`, `outline`. |
| `color` | Button, Link, Chip, Check button, Switch, Icon | `neutral` (default), `primary`, `secondary`, `success`, `warning`, `danger`. Icon also has `page`, which paints `bg-page`. |
| `size` | Controls and icons | Component-specific. Padding and type stay on the numeric and type scales. |
| `themeColor` | Section, Card, Media, Plain card, Tabs | A surface tint (`primary`, `primary-dark`, `dark-gray`, `green`). It is not a control color. |
| `type` | Alert | `info`, `success`, `warning`, `error`. Alert is status, not a control variant. |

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

## Press

`[data-press]` is the shared press treatment. It stretches on press and settles on release. It is CSS, except the switch thumb.

It is on buttons, chips, clickable cards, image cards, linked media, the check button's visible label, the combobox trigger, and segment controls. Dropdown menus stay excluded.

## Switch

The switch is a real checkbox with `role="switch"`. The thumb is a pill (`h-6 w-8 rounded-pill`) on a `h-7 w-14` track. While the pointer or Space is held, `resources/js/components/forms/switch.js` stretches the thumb. On release, `animate()` from `motion` springs it across. The spring has to be interruptible, which is why this one interaction is JavaScript. The track classes are built with `Sleak\Support\ClassFactory`.

## Adding a component to the styleguide

The styleguide is `App\Styleguide`, registered from `ThemeServiceProvider`. It is not a feature.

1. Add the examples as `resources/views/styleguide/sections/{id}.blade.php`. Give each example heading `id="{id}-{slug}"`.
2. Add an entry in `App\Styleguide\Catalog`. Pass the component class when one exists. The sidebar, the page, and the props table all read that list.
3. `App\Styleguide\Props` reads the constructor (name, type, default, docblock) and, for a Parity component, the allowed values from `compose()` match cases.
