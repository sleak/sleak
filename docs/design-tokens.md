# Design tokens

Colors in markup are semantic roles. Dark mode rebinds the roles. It does not add `dark:` utilities and it does not flip a gray scale.

## Roles

- Brand: `brand-primary`, `brand-secondary`, `brand-info`, `brand-success`, `brand-warning`, `brand-error`, plus steps `faint`, `subtle`, `deep`, and `darker`.
- Accent: `accent`, the brand primary color. Focus rings on fields and controls use it (`ring-accent`, `outline-accent`).
- Text: `text-primary`, `text-secondary`, `text-muted`, `text-faint`, `text-inverse`, `on-brand`, `on-inverse`.
- Background: `page`, `surface`, `subtle`, `muted`, `inverse`, `scrim`, `overlay`. `scrim` lightens in dark mode. `overlay` is the dark veil on photos and video and stays dark.
- Border: `border-subtle`, `border-default`, `border-strong`, `contrast`.
- Radius: `rounded-subtle`, `rounded-default`, `rounded-large`, and `rounded-pill`.
- Space, for `gap`, `space-x`, and `space-y` (including `space-nested-y`): `none` (0), `subtle` (0.25rem), `compact` (0.5rem), `default` (1rem), `relaxed` (2rem), and `large` (3rem). Padding, margin, and sizing stay on the numeric scale.

Component roles alias the colors: `button-*`, `icon-*`, `alert-*`, `input-*`, `dialog-*`, `drawer-*`. Input focus uses `accent`.

The segmented controls each have their own roles, so one can be retuned without the others:

- Segment: `segment-track`, `segment-thumb`, and the white-track pair `segment-track-page`, `segment-thumb-page`.
- Tabs: `tabs-track` (`surface` in light mode, a shade lighter than the segment track), `tabs-indicator`, `tabs-track-page`, `tabs-indicator-page`. A colored tab pill uses the `brand-*-subtle` steps instead.
- Theme switcher: `theme-switcher-track`, `theme-switcher-track-page`, `theme-switcher-thumb` (brand primary), `theme-switcher-thumb-text`.

They are declared for light and again for dark, so a nested `.dark` section resolves them against its own surfaces. The thumb stays lighter than its track in both. `ease-glide` is the shared easing for the sliding pills.

Type roles set size and line height for content: `caption`, `interface`, `body`, `preamble`, `heading-sm` through `heading-xl`, and `display-sm` through `display-2xl`. Use them on text that is that role: a heading, a preamble, body copy, or a caption. `Heading` `size` uses those names. Weights are `font-regular`, `font-medium`, `font-semibold`, `font-bold`.

Buttons, fields, links, badges, menus, and other chrome use the primitive steps `text-xs` through `text-9xl`. A component size does not point at `body` or `interface`. `text-primary` and `text-secondary` are colors, not sizes.

Containers and half containers use `prose`, `content`, `page`, and `wide`. Those roles live in `semantic.css` and point at primitive steps: prose is 3xl (46rem), content is 6xl (75rem), page is 8xl (85rem), and wide is 9xl (90rem). `theme.json` uses the content width as `contentSize` and the wide width as `wideSize`. Half widths are half of the same roles. Padding, margin, and sizing stay on steps 0–12. Vertical spacing, gap, and stack spacing use `none`, `subtle`, `compact`, `default`, `relaxed`, and `large`.

## Where they live

- `resources/css/theme/_primitives.css` — palette, the container step scale, the `--text-xs` to `--text-9xl` scale, and the radius scale. `:root` is at the top. These values do not change between light and dark.
- `resources/css/theme/_semantic.css` — role bindings. Light color roles are on `:root` and `.dark .default`. Dark color roles are on `.dark` and `html.dark .default`. `@theme inline` points each utility at the role (`--color-page: var(--page)`), so there is no `--token-` prefix. The editor palette in `theme.json` repeats the light role colors as concrete values, because the color picker cannot read `var(--…)`.
- `theme.json` — the editor palette and the semantic font sizes. Block color pickers read it with `useSettings('color.palette')`. A block that stores a variant name (`primary`, `gray`) maps that name to a palette slug in its editor.
