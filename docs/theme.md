# Theme

Qelvo is a block theme: its templates are block markup that editors can also
change in the Site Editor (Appearance → Editor).

## Templates

| File | Purpose |
| --- | --- |
| [`templates/index.html`](../templates/index.html) | Every listing: the blog index, the posts page, archives and search results. It prints the view's heading, then a Query Loop with each post's featured image, title link, date and excerpt, pagination, and a "nothing found" message with a search form. |
| [`templates/singular.html`](../templates/singular.html) | Single posts and pages: title, featured image, content, page links and comments. |
| [`templates/404.html`](../templates/404.html) | Page not found, with a search form. |
| [`parts/header.html`](../parts/header.html) | Site title and the primary navigation. |
| [`parts/footer.html`](../parts/footer.html) | The © line. |

`theme.json` declares the two parts under `templateParts`, so the Site
Editor lists them in the Header and Footer areas.

Listings differ only in their heading, so `index.html` covers them all: each
heading block prints only on its own view. Add `archive.html`, `search.html`,
`single.html` or `page.html` when a view needs markup of its own; WordPress
picks the most specific template that exists.

### Text in templates

`.html` files cannot hold translatable strings, so text lives in patterns
that the templates and parts insert with the Pattern block:

| Pattern | Used by | Holds |
| --- | --- | --- |
| [`patterns/header.php`](../patterns/header.php) | `parts/header.html` | The site title and the Navigation block, with its "Primary menu" label |
| [`patterns/footer.php`](../patterns/footer.php) | `parts/footer.html` | The © line with the current year and site name |
| [`patterns/hidden-404.php`](../patterns/hidden-404.php) | `templates/404.html` | The 404 heading, message and search form |
| [`patterns/hidden-no-results.php`](../patterns/hidden-no-results.php) | `templates/index.html` | The "nothing found" message and search form |

They set `Inserter: no`, so editors don't see them in the inserter. A
template with no text of its own, like `singular.html`, holds its blocks
directly.

### Menus

The header's Navigation block has no menu of its own. It shows the most
recently published navigation menu, which editors create and edit in the
Site Editor under Navigation; with none, WordPress creates one that lists the
site's pages. Submenus work and open with a button; on narrow screens the
menu collapses behind a menu button. There are no menu locations.

### Headings

Every page has exactly one `<h1>`. Singular views use the post or page title,
archives the archive title, search results the search heading, the 404 page
"Page not found", and a separate posts page its page title. The front page
that lists the latest posts has no title of its own, so only there the site
title in the header is the `<h1>`; everywhere else it is a `<p>`. Post titles
in listings are `<h2>`, as is the comments heading.

Two of these need PHP, in [`Qelvo\Core\Templates`](../inc/core/class-templates.php):

- The header's Site Title block has the class `qelvo-header__title` and level
  0 (a `<p>`); the class raises it to an `<h1>` on the front page that lists
  posts.
- WordPress has no block for the posts page title. `index.html` holds a
  Heading bound to the `qelvo/posts-page-title` block bindings source, which
  prints the title on the posts page and nothing on other views.

The same class adds page links after the content of a post split with the
Page Break block, which the Post Content block leaves out.

### Skip link

WordPress adds a "Skip to content" link before the header of every block
template and styles it. It points at `<main>`, which each template sets with
the Group block's `tagName`.

## Styles

Most styling is in `theme.json` and in the block attributes of the templates,
parts and patterns. Global SCSS under `src/styles/` holds only the base rules
`theme.json` cannot express. `npm run build` and `npm run dev` compile it:

```text
src/styles/
├── abstracts/        # variables, mixins, functions: outputs NO CSS
│   ├── _breakpoints.scss
│   └── _mixins.scss
├── base/             # HTML element styles
│   ├── _media.scss
│   └── _typography.scss
├── components/       # rules for core classes and theme components
│   └── _screen-reader-text.scss
├── main.scss         # frontend entry → build/styles/main.css
└── editor.scss       # editor entry → build/styles/editor.css
```

`Qelvo\Core\Assets` enqueues `build/styles/main.css` (and `main-rtl.css` for
right-to-left languages) on the frontend. `Qelvo\Core\Setup` loads
`build/styles/editor.css` into the editor canvas with `add_editor_style()`,
so the editors, the Site Editor included, get the same base styles.

| What | Where |
| --- | --- |
| Design tokens: colors, fonts, sizes, spacing | `theme.json`, used in SCSS as `var(--wp--preset--…)` |
| A core block's look everywhere | `theme.json` (`styles.blocks`), for example the site title's size |
| One instance's look, such as the footer's font size | That block's attributes in the template, part or pattern |
| Layout: widths, flex rows, gaps | Group block layout settings in the template, part or pattern |
| Breakpoints, mixins | `src/styles/abstracts/`. SCSS variables are fine here: `theme.json` has no breakpoints and `var()` doesn't work in media queries. |
| HTML element styles | `src/styles/base/` |
| Rules a block setting cannot express | A partial in `src/styles/components/`, targeting a `qelvo-` class set on the block |
| Editor-only rules | `src/styles/editor.scss` |
| A custom block's own styles | The plugin that registers the block, never the theme (see [Patterns and blocks](patterns.md#custom-blocks)) |

Theme classes set on blocks use BEM names with a `qelvo-` prefix, such as
`.qelvo-header`, `.qelvo-header__inner` and `.qelvo-footer`; never generic
names like `.header` or `.menu`. `_screen-reader-text.scss` styles core's
`.screen-reader-text` class on every page; core prints those rules only
alongside some of its blocks.

Files in `abstracts/` must never output CSS, because every file that uses them
would get its own copy. A partial uses them with `@use`:

```scss
@use "../abstracts/breakpoints" as *;

.qelvo-header__inner {
	@include from(md) {
		flex-wrap: nowrap;
	}
}
```

Qelvo Blocks keeps a copy of `_breakpoints.scss` for its blocks; change both
when a project uses the two together.

Add a new partial to the matching folder and `@use` it from `main.scss`
(and from `editor.scss` if the editor needs it too). `npm run lint:css`
checks every `.scss` file under `src/`.

## Design tokens

[`theme.json`](../theme.json) defines the theme's own presets and turns off
core's default palette, gradients, duotone filters, font sizes and spacing
sizes, so the editor offers only these. Global SCSS and block styles use the
presets through their CSS variables; `theme.json` styles use the
`var:preset|…` form.

| Preset | Slugs | CSS variable example | Used in |
| --- | --- | --- | --- |
| Color | `base`, `surface`, `contrast`, `muted`, `accent`, `accent-contrast` | `var(--wp--preset--color--accent)` | Page background and text, links, buttons, captions |
| Font family | `system-sans`, `monospace` | `var(--wp--preset--font-family--system-sans)` | Body and headings; code, Code and Preformatted blocks |
| Font size | `small`, `medium`, `large`, `x-large`, `xx-large` | `var(--wp--preset--font-size--small)` | Body (`medium`), `h1`–`h6`, captions, `<small>`, site title (`large`), footer and post dates (`small`) |
| Spacing | `20`, `30`, `40`, `50`, `60`, `70`, `80` | `var(--wp--preset--spacing--40)` | Page inset (`40`), button padding, space above `<main>` (`50`) and the footer (`60`) |

The colors are neutral placeholders. Every text and background pair the
theme uses meets WCAG 2.2 AA: `contrast` on `base` 17.7:1, `muted` on `base`
7.7:1, `accent` on `base` 6.7:1 and `accent-contrast` on `accent` 6.7:1
(`surface` behind any of them stays above 6:1). Links keep their underline,
because `accent` differs from body text by color alone. Links and buttons get
a 2px outline on focus. Custom colors stay enabled so editors can pick a
one-off color; set `settings.color.custom` to `false` to limit them to the
palette.

Spacing uses `spacingSizes` rather than `spacingScale`: a scale can only
multiply or add a fixed step, while explicit sizes allow `clamp()` values,
used here from `50` up so larger gaps shrink on small screens. Font sizes use
fluid typography with explicit minimum and maximum values from `large` up.

### Replace the tokens

Change the values (`color`, `fontFamily`, `size`) and names in `theme.json`,
but keep the slugs. Saved content and block markup store presets by slug, for
example `has-accent-background-color` or `var:preset|spacing|50`, so renaming
or removing a slug silently drops those styles from existing posts. Add new
slugs for new tokens. After changing a color, check the contrast pairs above
again.

Core's default presets are hidden, not removed: WordPress still prints their
CSS variables and classes, so content saved with a core preset (for example
`has-vivid-red-color`) keeps its color.

### Add a local font

Put a WOFF2 file in the theme, for example
`assets/fonts/inter-variable.woff2`, and add a family with `fontFace` to
`settings.typography.fontFamilies`:

```json
{
	"slug": "inter",
	"name": "Inter",
	"fontFamily": "Inter, system-ui, sans-serif",
	"fontFace": [
		{
			"fontFamily": "Inter",
			"fontStyle": "normal",
			"fontWeight": "400 700",
			"fontDisplay": "swap",
			"src": [ "file:./assets/fonts/inter-variable.woff2" ]
		}
	]
}
```

Then point `styles.typography.fontFamily` (or a heading's) at
`var:preset|font-family|inter`. WordPress prints the `@font-face` rules in
`<head>`, resolving `file:./` to the theme folder.
Ship only the weights and styles the design uses: one variable file, or a
regular and a bold file. `font-display: swap` shows the fallback font until
the file loads instead of hiding the text.

## Style ownership

`theme.json` owns the theme's design tokens (see [Design tokens](#design-tokens)),
its content and wide widths (42rem and 72rem), and the page inset, which uses
the `40` spacing preset. It turns on `useRootPaddingAwareAlignments`: core
puts the top and bottom inset on `.wp-site-blocks`, the wrapper around every
block template, and the side inset on blocks with a constrained layout at the
top level, which get the `has-global-padding` class. Full-width blocks reach
the viewport edges with negative margins while their content keeps the inset.

Each template's `<main>` is a Group with a constrained layout, so its blocks
get the content width. On singular views the Post Content block is full width
with a constrained layout of its own, so blocks inside a post get the content
width, `alignwide` blocks the wide width and `alignfull` blocks the full
viewport width. The header and footer use the same layout, so the site title
lines up with the content column.

The patterns use native block markup. Core owns the Group layout, navigation,
comments and button styling. Blocks from Qelvo Blocks read this theme's
presets through their CSS variables, so they follow the tokens above without
any theme CSS. `style.css` holds only the theme header and is not enqueued.

## Changes made in the Site Editor

Saving a template or part in the Site Editor stores a copy in the database,
and WordPress uses that copy instead of the file from then on. Later changes
to the file don't reach that site until the copy is reset with
"Reset" in the Site Editor; [Deploy](deploy.md#templates-saved-in-the-database)
shows how to find such copies. Keep the theme's files as the source of truth
and make lasting changes there.
