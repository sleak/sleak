# Sleak roadmap

Working plan for Sleak 3.x: keep the theme a **premium Sage/Acorn starting point** that stays overviewable, while moving reusable infrastructure into Composer packages and proving optional **domain features** inside the theme.

Sleak sits between Roots Sage (lean fundamentals) and a full agency product theme. The goal is code we can publish as a public starter fork of Sage without apologizing for dual stacks, abandoned experiments, or undocumented edge cases.

Parity (`adamalexandersson/parity`) remains the component/editor contract. This roadmap is **theme-owned**; Parity’s [reference theme track](https://github.com/adamalexandersson/parity/blob/main/docs/roadmap.md) still applies for schema-only migration and `parity:doctor` in theme CI.

- [Guiding principles](#guiding-principles)
- [Locked decisions](#locked-decisions)
- [Packaging philosophy](#packaging-philosophy)
- [Package map](#package-map)
- [Current state (3.1)](#current-state-31)
- [3.1 — Semantic design tokens](#31--semantic-design-tokens)
- [3.2 — Foundations and honesty](#32--foundations-and-honesty)
- [3.3 — Support utilities, Alpine, entry views](#33--support-utilities-alpine-entry-views)
- [3.4 — Extract query and Gutenberg packages](#34--extract-query-and-gutenberg-packages)
- [3.5 — Public starter](#35--public-starter)
- [Feature architecture](#feature-architecture)
- [Out of scope / deferred](#out-of-scope--deferred)
- [Versioning](#versioning)

---

## Guiding principles

1. **Theme = skin + kit.** Layouts, Parity components, Gutenberg block implementations, design tokens, presets, and transforms stay in the theme (copyable, fork-friendly). Reusable **engines** become packages.
2. **One story per concern.** No undocumented dual stacks, half-migrated component layers, or scaffolding for empty folders. Where two tools coexist, each has a documented job.
3. **WP_Query façade as the default API; Eloquent as an opt-in power lane.** Everyday CPT/taxonomy work uses PostQuery / `BasePostModel`. `app/Models/*` stays for advanced SQL (joins, aggregates, relations) and future custom tables via Acorn migrations — not as a Corcel replacement.
4. **Semantic tokens over raw primitives.** Markup uses `brand-*`, `text-*`, `bg-*`, and `border-*` roles. Dark mode rebinds those tokens. Primitives stay in `resources/css/_theme/primitives.css` and are not used as utilities.
5. **Optional power.** Typesense, heavy i18n, styleguide, aggressive admin cleanup — opt-in, not default-on for a public starter story.
6. **Features encapsulate domains, not the UI kit.** Shared components and blocks never live inside a feature. Features own Livewire screens, routes, views, and domain wiring for one product area.
7. **Workarounds are package gaps.** Prefer fixing Parity / extracted packages over permanent theme hacks (same rule as Parity’s reference track).
8. **Publishable pride.** Every remaining public API should be documented, tested, and something we would defend in a README.

---

## Locked decisions

### Query layer

- **Keep** `PostQuery`, `BaseQueryBuilder`, `BasePostModel`, `BaseTaxonomyModel`, factories, collections, `#[Model]` as the **default** WordPress façade (`Event::first()`, loops, composers, features).
- **Keep** `app/Models/*` Eloquent models (`Post`, meta, terms, relationships) on the `wordpress` connection as a **secondary** lane for performance-sensitive joins, taxonomy graphs, and custom tables from Acorn migrations.
- Document the split: façade respects `WP_Query` / plugin hooks; Eloquent is raw SQL via Laravel — prefer ID queries then `PostFactory::make()` when presentation needs typed models.
- **Do not** adopt Corcel or replace the façade with Eloquent-as-default in 3.x.
- Extract the **façade** to a Composer package (working name **`sleak/query`**) together with `make:posttype` / `make:taxonomy` and stubs. Eloquent WP table models stay in the theme (or a later optional pack) until the connection + relations are proven.

### Gutenberg scaffolding

- **Replace** `imagewize/sage-native-block` with a slim theme-tailored package (working name **`sleak/gutenberg`**).
- Package owns: block scaffold command, `block.json` discovery/registration helpers, editor asset/iframe host patterns, allowlist/category helpers, editor config bridge patterns.
- Theme keeps: concrete `sleak/*` block JSX, dual-driver `editor.jsx`, Parity schemas.
- Parity keeps: schema renderer and canvas helpers.

### Utilities

- Extract well-scoped helpers to **`sleak/support`** (or similarly named): `AttributeFactory`, `InlineStyleFactory`, `ClassFactory` (while still needed), `Slug`, `General`.
- **`TaxonomyFactory`** moves with the query package, not support.
- **`Color`** stays theme/product-oriented unless a clear shared API emerges; default is keep in theme (or a later theme-kit package).

### Alpine

- Build a **registry + lifecycle pipeline** (register → boot → Livewire navigate/morph) with Vitest coverage.
- Imperative inits (`carousel`, `imageSlider`) and Alpine.data factories share one boot path.
- Editor canvas continues to follow Parity dual-driver rules (no Alpine sync hacks).

### Entry / loop views

- Replace ad-hoc `@includeFirst(['partials.post-types.content-' . get_post_type(), …])` with a **variant-aware resolver** (e.g. `default` / `featured` / custom → Blade component or partial).
- Prefer mapping to existing Parity components over pseudo wrapper components.

### Core namespace

- **`App\Core` is unclear** — split or rename by role (setup vs routing SEO vs view chrome). Do not dump Core into Features.

### Design tokens (semantic layer)

Shipped in 3.1. See [Semantic design tokens](#31--semantic-design-tokens) and `docs/design-tokens.md`. Tokens stay in the theme.

### Feature architecture

- **Keep** `FeaturesServiceProvider` + `app/Features/{Name}/Init.php` auto-loading.
- Features encapsulate **first-party domains** (Livewire, routes, views, feature-local commands).
- **Integrations** stay third-party (`Typesense`, `PolylangPro`, `ACF`, `Parity`).
- Showcase in 3.2: migrate **Search** + **AdvancedSearch** into `app/Features/Search`.
- Shared UI kit and Gutenberg blocks stay global — not inside features.
- Full “everything in a feature” (CPT + tax + ACF + blocks + components for the whole theme) stays **deferred**; prove the pattern on Search first.

---

## Packaging philosophy

Starter themes must be **easy to extend**. Packages create a tension: upgrades and one place to fix bugs vs “I need to change this and now I’m forking vendor.”

Sleak resolves that with **tiers**:

| Tier | Lives where | Customize how | Examples |
|------|-------------|---------------|----------|
| **Engine** | Composer package | Filters, config, subclass hooks — rarely fork | Parity, `sleak/query`, `sleak/gutenberg` host |
| **Support** | Small Composer package | Prefer config/extension points; fork only for deep changes | Attribute/Slug helpers |
| **Skin / kit** | **Theme (copied)** | Edit freely after clone | Blade/Parity components, block JSX, `_theme/` tokens, layouts, Features |
| **Optional product** | Optional Composer package | Require when needed | Shared ACF field types when reused across sites |

**Engines** are the right package candidates: hard to reinvent, security/bugfix value is high, projects should not drift on query hydration or block registration. They must ship **extension seams** (WordPress filters, config, documented overrides) so sites extend without forking.

**Skin** must stay in the theme. A starter that puts Button markup and `body-bg` behind a versioned package forces forks for every brand tweak — that fights the starter promise.

**Rule of thumb:** if a site will brand or reshape it on week one, keep it in the theme. If a site should inherit fixes for years without touching it, package it.

Parity already follows this: engine in Composer, theme owns transforms/presets/components.

---

## Package map

```text
adamalexandersson/parity     # engine: component schema + editor runtime (exists)
sleak/query                  # engine: WP_Query façade ORM, CPT/taxonomy bases, factories, make:posttype|taxonomy
sleak/gutenberg              # engine: block scaffold + register + editor host (replaces Imagewize)
sleak/support                # support: Attribute/InlineStyle/Class factories, Slug, General, …
sleak theme                  # skin/kit: tokens, components, blocks, Features, Integrations glue, Eloquent app/Models
```

Exact Packagist vendor/name can be finalized at extract time; names above are working titles.

---

## Current state (3.1)

**3.1** is the semantic token release. Primitives, roles, and the editor palette live in the theme. See [Semantic design tokens](#31--semantic-design-tokens).

Shipped through **3.0.3**:

- Parity-driven components and dual-driver Gutenberg organizers
- Custom WP_Query façade model layer in-theme
- Eloquent `app/Models/*` on `wordpress` connection (present; not yet a documented call-site pattern)
- Native `sleak/*` blocks + Imagewize scaffolder
- Typesense integration + Livewire Search / AdvancedSearch
- Large styleguide route, Swedish-leaning search routes
- Empty Features auto-loader (no features yet)
- Partial ClassFactory-era components still present

---

## 3.1 — Semantic design tokens

Shipped in the theme as 3.1.0. 3.1.1 keeps semantic font sizes through class merging and uses inverse ink on vertical-menu hover and active states. Roles rebind in `.dark`. A `.default` panel inside a dark region uses the light palette again. See `docs/design-tokens.md`.

- [x] Freeze brand scales as static OKLCH primitives
- [x] Bind `brand-*`, `text-*`, `bg-*`, and `border-*` roles, including button, icon, alert, input, and modal tokens
- [x] Rebind those roles in `.dark` instead of swapping gray scales
- [x] Move components, templates, and block editors off raw palette utilities
- [x] Semantic-only `theme.json` palette and font sizes, with no primitive aliases
- [x] `parity:safelist` on the build
- [x] Editor nested spacing reads the spacing roles
- [x] Full styleguide pass in light and dark

---

## 3.2 — Foundations and honesty

Theme still owns infrastructure, but contradictions and dead weight go away. Features get a real showcase.

### Cleanup

- [x] Keep `app/Models/*`; document façade vs Eloquent lanes in README / AGENTS (when to use each, bridge via IDs → `PostFactory`)
- [x] Ensure `wordpress` DB connection is real and documented for Eloquent models (prefix, same DB as WP); the unused migrations path is removed
- [x] Remove or finish empty scaffolding only used by Features that do not exist yet (keep Features provider; Search is the first feature)
- [x] Align post type layout conventions: flat files. `{Name}.php` is the façade model, `{Name}Type.php` is the registrar. `make:posttype` writes that layout.
- [x] Styleguide route is registered only when `wp_get_environment_type()` is not `production`. Header links stay.
- [x] Soften defaults: Typesense opt-in (`TYPESENSE_ENABLED`, default false) with PostQuery fallback; block allowlist in `config/blocks.php` and the `sleak/blocks/allowed` filter; `Cleanup` dashboard and comments are opt-in (`SLEAK_REMOVE_DASHBOARD`, `SLEAK_DISABLE_COMMENTS`)
- [x] AGENTS.md matches the theme: no `dark:` utilities. `dark` on Section and Plain Card is a block attribute.
- [x] README / AGENTS honesty pass (phantom `BaseRepository` removed; Parity, Features, and the query lanes are described)

### Parity track (theme)

- [ ] Continue migrating remaining components to schema-only `compose()` (moved to 3.3)
- [x] `config/components/*` stays. `vertical-menu`, `table-of-contents`, and `carousel-slide` still read those files.
- [x] Keep `parity:doctor` green in theme CI

### Core namespace

- [x] Split `App\Core`:
  - Setup: `Theme`, `Widgets` stay in `App\Core`
  - Routing: `App\Routing\RouteSeo`
  - View chrome: `App\View\Chrome\Header`, `Breadcrumbs`, `DocumentSidebar`
- [x] Update `ThemeServiceProvider` registrations and docs

### Feature showcase — Search

Migrate header quick search and full-page advanced search into a self-contained feature:

```text
app/Features/Search/
  Init.php                 # service provider: Livewire, routes, views, config
  Livewire/Search.php
  Livewire/AdvancedSearch.php
  resources/views/...      # or theme views namespaced to the feature
```

Checklist:

- [x] Move `app/Livewire/Search.php` and `AdvancedSearch.php` under `app/Features/Search`
- [x] Move related Blade (`livewire/search`, `search.blade.php` wiring) to the feature (or feature namespaces)
- [x] Register Livewire components and any feature config from `Features/Search/Init.php`
- [x] Keep Typesense as an **Integration**; feature depends on it when enabled, falls back to PostQuery when not
- [x] Update header / routes to reference the feature components
- [x] Document the Search feature as the reference layout in AGENTS.md / README
- [x] Add a short “how to add a feature” section with Search as the example

### Entry views (spike)

- [x] Design variant-aware entry resolver API (`default` / `featured` / … → component or partial)
- [x] Spike on Posts block + one archive template (full rollout in 3.3)

`App\View\EntryResolver::views()` and the `entry_views()` helper return the include order: `content-{type}-{variant}`, `content-{variant}`, `content-{type}`, `content`. Home and the Posts block (grid and carousel) use it. The other archives still call `@includeFirst` directly. A `featured` variant has no partial yet, so it falls through to the type default. 3.3 should roll the helper out and decide whether variants are partials or Parity components.

### Exit criteria

Documented dual-lane query story (façade default + Eloquent escape hatch), Features proven via Search, Core renamed/split, docs match reality, CI includes `parity:doctor`.

---

## 3.3 — Support utilities, Alpine, entry views

Schema-only `compose()` migration for the remaining Acorn components was deferred from 3.2.

### `sleak/support`

- [ ] Extract `AttributeFactory`, `InlineStyleFactory`, `ClassFactory`, `Slug`, `General`
- [ ] Document and Pest-test each public helper
- [ ] Re-evaluate overlap with Parity factories after schema-only migration; shrink or wrap as needed
- [ ] Keep `Color` in theme unless a shared API is clearly justified

### Alpine pipeline

- [ ] Component registry (`defineComponent` / register API)
- [ ] Boot pipeline: plugins → data components → imperative inits
- [ ] Livewire navigate / morph re-init hooks
- [ ] Vitest suite for registry and lifecycle
- [ ] Wire existing UI/organizer/content Alpine modules through the registry

### Entry / loop templates

- [ ] Ship resolver used by archives, home, taxonomy templates, and ACF Posts block
- [ ] Config or post-type method maps variants → Parity components / partials
- [ ] Fallback chain: `type+variant` → `type+default` → global default
- [ ] Migrate `resources/views/partials/post-types/*` to the new system
- [ ] Docs + styleguide (dev) examples for `featured` vs `default`

### Exit criteria

Utilities packaged; Alpine boot is professional and tested; loops are variant-driven without pseudo-components.

---

## 3.4 — Extract query and Gutenberg packages

### `sleak/query`

- [ ] Extract abstracts: `BasePostModel`, `BaseTaxonomyModel`, `BaseQueryBuilder`, `TaxonomyQueryBuilder`, `BasePostType`, `BaseTaxonomy`
- [ ] Extract `PostQuery`, `PostFactory`, `TaxonomyFactory`, `PostCollection`, `TermCollection`, `#[Model]`
- [ ] Extract `PostTypeMakeCommand`, `TaxonomyMakeCommand`, stubs
- [ ] Theme requires the package; concrete `App\PostTypes\*` / `App\Taxonomies\*` remain in theme
- [ ] Theme keeps `App\Models\*` Eloquent WP-table models (not part of `sleak/query` extract)
- [ ] Pest coverage for query builders, hydration flags, pagination IDs
- [ ] Package README: Laravel-like DX guide (`Post::query()`, scopes, ACF hydration); theme docs cover Eloquent lane separately

### `sleak/gutenberg`

- [ ] Replace `imagewize/sage-native-block` dependency
- [ ] Move scaffold command (today’s `NativeBlockMakeCommand` / `setup.php` workaround)
- [ ] Move registration / editor host patterns from `app/Blocks/Blocks.php` (theme keeps thin wrapper or uses package directly)
- [ ] Editor config bridge helpers; theme still supplies icon/AJAX payload
- [ ] Document dual-driver recipe; do not pull Alpine sync into the package
- [ ] Migrate AGENTS.md / README commands to the new binary

### Exit criteria

Theme no longer vendors ORM or Imagewize; `composer.json` depends on `sleak/query` + `sleak/gutenberg`.

---

## 3.5 — Public starter

### Optional extract (if reuse justifies it)

- [ ] ACF field types (SvgPicker, ThemeColorPicker) as optional package if reused across sites

### Public starter

- [ ] Extract a lean public starter from Sleak (Parity’s open “consider extracting a starter” item)
- [ ] English-first defaults; locale packs for Swedish routes/strings
- [ ] Minimal example blocks + a few Parity components (not the full 5k-line styleguide)
- [ ] Abstract unstable WP editor APIs behind the Gutenberg package
- [ ] Architecture decision records: why WP_Query façade + Eloquent escape hatch, Features vs Integrations, dual-driver editor, engine packages vs theme skin, semantic tokens
- [ ] Contributing + license ready for public GitHub
- [ ] Starter README explains: edit tokens/components in theme; upgrade engines via Composer

### Exit criteria

Clone → Composer → Vite yields a trustworthy starter; Typesense / Polylang remain theme Integrations (not separate packages); brand changes do not require forking packages.

---

## Feature architecture

### What a feature is

A **Feature** is a first-party product slice registered by `App\Features\{Name}\Init` (service provider), auto-loaded by `FeaturesServiceProvider`.

Typical contents:

| May include | Must not include |
|-------------|------------------|
| Livewire components | Shared Parity UI kit (`Button`, `Section`, …) |
| Feature routes / views | Global Gutenberg block library |
| Feature-local commands | Third-party SDK wrappers (those stay Integrations) |
| Feature config | Cross-cutting Theme setup |

### What an Integration is

An **Integration** wraps an external system (`Parity`, `Typesense`, `PolylangPro`, `AdvancedCustomFields`, …) under `app/Integrations/{Name}/Init.php`.

Features **consume** integrations; they do not own vendor clients.

### Reference layout — Search (3.2)

```text
app/Features/Search/
├── Init.php
├── Livewire/
│   ├── Search.php              # header / quick search
│   └── AdvancedSearch.php      # full search page
└── (views as decided in 3.2)

app/Integrations/Typesense/     # unchanged ownership
resources/views/layouts/header  # <livewire:…> points at feature components
routes/web.php                  # search route may be registered from Init
```

Search is the **canonical example** of encapsulation. Additional domains (e.g. Document) only follow after Search is clean and documented.

### Explicitly deferred

- Moving the entire theme into features
- Putting CPT + taxonomy + ACF + blocks + Parity components for one post type entirely inside one feature folder (revisit after Search + optional domain pack success)

---

## Out of scope / deferred

- Replacing the WP_Query façade with Corcel, or making Eloquent the default post API
- Making BEM/kebab naming the default for Sleak Tailwind components (Parity supports it; theme migration is optional)
- Publishing Packages before 3.4 extract checklists are green
- Extracting Typesense or Polylang into separate Composer packages
- Full feature-folder architecture for all theme code

---

## Versioning

| Version | Meaning |
|---------|---------|
| **3.0.x** | Parity 1.x theme line; patches and small fixes |
| **3.1** | Semantic design tokens |
| **3.2** | Foundations, Core clarity, Search feature showcase |
| **3.3** | `sleak/support`, Alpine pipeline, entry variants |
| **3.4** | `sleak/query` + `sleak/gutenberg` extracted |
| **3.5** | Public starter extraction |

Theme semver: breaking removals of public theme APIs bump minor carefully within 3.x only when packages absorb them with clear upgrade notes. Package extracts should prefer **additive** theme upgrades (`composer require` + namespace imports) over big-bang breaks.

---

## Related docs

- [Migrating from DSL](migrating-from-dsl.md) — Sleak 2.x → Parity 3.0
- [AGENTS.md](../AGENTS.md) — agent/theme conventions (update as Features and packages land)
- [Parity roadmap](https://github.com/adamalexandersson/parity/blob/main/docs/roadmap.md) — schema/editor package track
