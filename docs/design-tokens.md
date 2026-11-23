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

Component roles alias the colors: `button-*`, `icon-*`, `alert-*`, `input-*`, `modal-*`. Input focus uses `accent`.

Type roles set size and line height for content: `caption`, `interface`, `body`, `preamble`, `heading-sm` through `heading-xl`, and `display-sm` through `display-2xl`. Use them on text that is that role: a heading, a preamble, body copy, or a caption. `Heading` `size` uses those names. Weights are `font-regular`, `font-medium`, `font-semibold`, `font-bold`.

Buttons, fields, links, badges, menus, and other chrome use the primitive steps `text-xs` through `text-9xl`. A component size does not point at `body` or `interface`. `text-primary` and `text-secondary` are colors, not sizes.

Containers and half containers use `prose`, `content`, `page`, and `wide`. Those roles live in `semantic.css` and point at primitive steps: prose is 3xl, content is 5xl, page is 7xl, and wide is 8xl. Half widths are half of the same roles. Padding, margin, and sizing stay on steps 0–12. Vertical spacing, gap, and stack spacing use `none`, `subtle`, `compact`, `default`, `relaxed`, and `large`.

## Where they live

- `resources/css/theme/_primitives.css` — palette, the container step scale, the `--text-xs` to `--text-9xl` scale, and the radius scale. `:root` is at the top. These values do not change between light and dark.
- `resources/css/theme/_semantic.css` — role bindings. `:root` is at the top. `.dark` rebinds the color roles. `@theme inline` points each utility at the role (`--color-page: var(--page)`), so there is no `--token-` prefix.
- `theme.json` — the editor palette and the semantic font sizes. Block color pickers read it with `useSettings('color.palette')`. A block that stores a variant name (`primary`, `gray`) maps that name to a palette slug in its editor.

## Checks

`npm run parity:safelist` writes `resources/css/_parity-safelist.css`. Both `app.css` and `editor.css` import it. `predev` and `prebuild` run the safelist.
