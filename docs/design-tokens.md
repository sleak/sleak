# Design tokens

Colors in markup are semantic roles. Dark mode rebinds the roles. It does not add `dark:` utilities and it does not flip a gray scale.

## Roles

- Brand: `brand-primary`, `brand-secondary`, `brand-info`, `brand-success`, `brand-warning`, `brand-error`, plus steps `faint`, `subtle`, `deep`, and `darker`.
- Accent: `accent`, the brand primary color. Focus rings on fields and controls use it (`ring-accent`, `outline-accent`).
- Text: `text-primary`, `text-secondary`, `text-muted`, `text-faint`, `text-inverse`, `on-brand`, `on-inverse`, `on-tint` (text on a tinted or light brand fill: black in light mode, near-black zinc-950 in dark mode).
- Background: `page`, `surface`, `subtle`, `muted`, `inverse`, `scrim`, `overlay`. `scrim` lightens in dark mode. `overlay` is the dark veil on photos and video and stays dark.
- Border: `border-subtle`, `border-default`, `border-strong`, `contrast`.
- Radius: `rounded-subtle`, `rounded-default`, `rounded-large`, and `rounded-pill`.
- Space, for `gap`, `space-x`, and `space-y` (including `space-nested-y`): `none` (0), `subtle` (0.25rem), `compact` (0.5rem), `default` (1rem), `relaxed` (2rem), and `large` (3rem). Padding, margin, and sizing stay on the numeric scale.

Component roles alias the colors: `button-*`, `icon-*`, `alert-*`, `input-*`, `dialog-*`, `drawer-*`. Input focus uses `accent`.

## Component roles

Component roles are grouped by component: heading, button, icon, chip, alert, input, dropdown, dialog, drawer, segment, tabs, and theme switcher. Each role is declared once and points at base roles, never at a dark override. Light and dark come from the base roles underneath, so a component also follows a nested `.dark` section and a `.default` panel.

When a component needs a value that differs by mode, the difference belongs in a base role, not in the component:

- `raised` is a fill on a subtle track: white in light mode, `muted` in dark mode. Neutral sliding pills use it.
- `on-tint` is text on a tinted or light brand fill: black in light mode, near-black in dark mode.
- Each brand color has a tint family for small tinted controls:
  - `brand-{color}-tint`: the fill. The `subtle` tint in light mode, the solid brand color in dark mode, like solid buttons.
  - `-tint-hover`: `faint` in light mode, `deep` in dark mode.
  - `-tint-text`: `darker` in light mode, `on-tint` in dark mode.
  - `-tint-ring`: the brand color in light mode, the very light `darker` step in dark mode, so a focus ring shows on the solid fill.

Soft buttons, soft chips, soft icons, and colored tab pills use the tint family. Alerts, the large surfaces (section, card, plain card, media), check buttons, and the vertical menu keep the `faint` and `subtle` steps, which are deep tints in dark mode. Check buttons and the menu tell their states apart by tint versus solid fill.

Per component:

- Heading: `heading-text`, the color of Heading components and Gutenberg heading blocks. `Ui/Heading/heading.css` applies it to `[data-component="heading"]` and `.wp-block-heading`, so the color is never saved as a class in block content and changing it never needs a block repair. A color utility on a heading (a drawer title, an alert heading, an editor color) still wins.
- Button: `button-{color}-{solid|outline|soft}-*`.
- Icon: `icon-{color}-fill`, `-text`, `-ring`, and `icon-{color}-soft-bg`, `-soft-text`.
- Chip: `chip-{color}-soft-bg`, `-soft-text`.
- Alert: `alert-{type}-bg`, `-border`, `-icon`, `-text`, for `info`, `success`, `warning`, `error`.
- Input: field, focus, state, and disabled roles, plus `input-icon` (the deep brand shade) for the icons in input, select, and combobox, and `input-chevron` (`text-muted`) for the select and combobox arrow.
- Dropdown: `dropdown-icon` (the deep brand shade) for item icons and `dropdown-chevron` (`text-muted`) for the trigger arrow.
- Segment: `segment-track`, `segment-thumb`, and the white-track pair `segment-track-page`, `segment-thumb-page`.
- Tabs: `tabs-track`, `tabs-indicator`, `tabs-track-page`, `tabs-indicator-page`, `tabs-indicator-{color}`, `tabs-indicator-text`, `tabs-ring-{color}`.
- Theme switcher: `theme-switcher-track`, `theme-switcher-track-page`, `theme-switcher-thumb`, `theme-switcher-thumb-text`.

`{color}` is `primary`, `secondary`, `success`, `warning`, or `danger`. `ease-glide` is the shared easing for the sliding pills.

Type roles set size and line height for content: `caption`, `interface`, `body`, `preamble`, `heading-sm` through `heading-xl`, and `display-sm` through `display-2xl`. Use them on text that is that role: a heading, a preamble, body copy, or a caption. `Heading` `size` uses those names. Weights are `font-regular`, `font-medium`, `font-semibold`, `font-bold`.

Buttons, fields, links, badges, menus, and other chrome use the primitive steps `text-xs` through `text-9xl`. A component size does not point at `body` or `interface`. `text-primary` and `text-secondary` are colors, not sizes.

Containers and half containers use `prose`, `content`, `page`, and `wide`. Those roles live in `semantic.css` and point at primitive steps: prose is 3xl (46rem), content is 6xl (75rem), page is 8xl (85rem), and wide is 9xl (90rem). `theme.json` uses the content width as `contentSize` and the wide width as `wideSize`. Half widths are half of the same roles. Padding, margin, and sizing stay on steps 0–12. Vertical spacing, gap, and stack spacing use `none`, `subtle`, `compact`, `default`, `relaxed`, and `large`.

## Where they live

- `resources/css/theme/_primitives.css` — palette, the container step scale, the `--text-xs` to `--text-9xl` scale, and the radius scale. `:root` is at the top. These values do not change between light and dark.
- `resources/css/theme/_semantic.css` — role bindings, in three blocks. Light base roles are on `:root` and `.dark .default`. Dark base roles are on `.dark` and `html.dark .default`. Accent, links, and the component roles are in one block on `:root`, `.dark`, and `.default`, grouped by component. `@theme inline` points each utility at the role (`--color-page: var(--page)`), in the same component groups, so there is no `--token-` prefix. The editor palette in `theme.json` repeats the light role colors as concrete values, because the color picker cannot read `var(--…)`.
- `theme.json` — the editor palette and the semantic font sizes. Block color pickers read it with `useSettings('color.palette')`. A block that stores a variant name (`primary`, `gray`) maps that name to a palette slug in its editor.
