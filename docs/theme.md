# Theme

## Templates

| File | Purpose |
| --- | --- |
| [`header.php`](../header.php) | Skip link, site logo or name, and the primary menu. |
| [`footer.php`](../footer.php) | Footer menu and the © site info line. |
| [`index.php`](../index.php) | Every view except 404: singular entries, the blog index, archives and search results. It prints the archive or search heading, then the loop. |
| [`template-parts/content.php`](../template-parts/content.php) | One post: the full entry with its thumbnail and comments on singular views, a summary (thumbnail, title link, date, excerpt) in listings. |
| [`template-parts/content-none.php`](../template-parts/content-none.php) | The "nothing found" message, with a search form on search results. |
| [`404.php`](../404.php) | Page not found, with a search form. |
| [`comments.php`](../comments.php) | Comment list, pagination and form, loaded by `comments_template()`. |

Archives, search and singular views differ from each other only in their
heading and in how one post is shown, so `index.php` and the template parts
cover them without `archive.php`, `search.php` or `singular.php`. Add one of
those when a view needs markup of its own, and reuse the template parts in it.

### Menus

Menus print one level of links. Submenus need a disclosure toggle, which
needs JavaScript the theme doesn't ship yet. A menu location with no menu
assigned prints no `<nav>` element.

### Headings

Every page has exactly one `<h1>`. Singular views use the post or page title,
archives the archive title, search results the search heading, the 404 page
"Page not found", and a separate posts page its page title. The front page
that lists the latest posts has no title of its own, so only there the site
name in the header is the `<h1>`; everywhere else it is a `<p>`. Post titles
in listings are `<h2>`, as are the comments headings.

## Styles

Global styles are written in SCSS under `src/styles/` and built with the
blocks by `npm run build` and `npm run dev`:

```text
src/styles/
├── abstracts/        # variables, mixins, functions: outputs NO CSS
│   ├── _breakpoints.scss
│   └── _mixins.scss
├── base/             # HTML element styles
│   ├── _media.scss
│   └── _typography.scss
├── components/       # parts rendered by PHP templates
│   ├── _footer.scss
│   ├── _header.scss
│   ├── _nav.scss
│   ├── _root-padding.scss
│   ├── _screen-reader-text.scss
│   └── _skip-link.scss
├── main.scss         # frontend entry → build/styles/main.css
└── editor.scss       # editor entry → build/styles/editor.css
```

`Qelvo\Core\Assets` enqueues `build/styles/main.css` (and `main-rtl.css` for
right-to-left languages) on the frontend. `Qelvo\Core\Setup` loads
`build/styles/editor.css` into the editor canvas with `add_editor_style()`,
so the editor gets the same base styles. `editor.scss` uses `base/` only,
because PHP-rendered components don't appear in the editor.

| What | Where |
| --- | --- |
| Design tokens: colors, fonts, sizes, spacing | `theme.json`, used in SCSS as `var(--wp--preset--…)` |
| Breakpoints, mixins | `src/styles/abstracts/`. SCSS variables are fine here: `theme.json` has no breakpoints and `var()` doesn't work in media queries. |
| HTML element styles | `src/styles/base/` |
| PHP-rendered parts (header, footer, nav) | `src/styles/components/` |
| Anything that belongs to one block | `src/blocks/<slug>/style.scss`, never the global files |
| Editor-only rules | The block's `admin.scss`, or `src/styles/editor.scss` for global ones |

PHP-rendered components use BEM class names with a `qelvo-` prefix, such as
`.qelvo-header`, `.qelvo-header__nav` and `.qelvo-footer__info`; never
generic names like `.header` or `.menu`. Both menus share `.qelvo-nav` and
`.qelvo-nav__list`. `_screen-reader-text.scss` styles core's
`.screen-reader-text` class, which the search form, pagination and comments
use for labels meant only for screen readers.

Files in `abstracts/` must never output CSS, because every file that uses them
would get its own copy. Blocks can use them, for example in
`src/blocks/callout/style.scss`:

```scss
@use "../../styles/abstracts/breakpoints" as *;

.wp-block-qelvo-callout {
	@include from(lg) {
		padding-inline-start: var(--wp--preset--spacing--50);
	}
}
```

Add a new partial to the matching folder and `@use` it from `main.scss`
(and from `editor.scss` if it is a base style). `npm run lint:css` checks
every `.scss` file under `src/`.

## Design tokens

[`theme.json`](../theme.json) defines the theme's own presets and turns off
core's default palette, gradients, duotone filters, font sizes and spacing
sizes, so the editor offers only these. Global SCSS and block styles use the
presets through their CSS variables; `theme.json` styles use the
`var:preset|…` form.

| Preset | Slugs | CSS variable example | Used in |
| --- | --- | --- | --- |
| Color | `base`, `surface`, `contrast`, `muted`, `accent`, `accent-contrast` | `var(--wp--preset--color--accent)` | Page background and text, links, buttons, captions, the skip link |
| Font family | `system-sans`, `monospace` | `var(--wp--preset--font-family--system-sans)` | Body and headings; code, Code and Preformatted blocks |
| Font size | `small`, `medium`, `large`, `x-large`, `xx-large` | `var(--wp--preset--font-size--small)` | Body (`medium`), `h1`–`h6`, captions, `<small>`, site title, footer |
| Spacing | `20`, `30`, `40`, `50`, `60`, `70`, `80` | `var(--wp--preset--spacing--40)` | Page inset (`40`), button padding, header, menus, footer, Callout, skip link |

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
`<head>` for classic themes too, resolving `file:./` to the theme folder.
Ship only the weights and styles the design uses: one variable file, or a
regular and a bold file. `font-display: swap` shows the fallback font until
the file loads instead of hiding the text.

## Style ownership

`theme.json` owns the theme's design tokens (see [Design tokens](#design-tokens)),
its content and wide widths (42rem and 72rem), and the page inset, which uses
the `40` spacing preset. It turns on `useRootPaddingAwareAlignments`, so core
applies the side inset to elements with the `has-global-padding` class
instead of `body`, and full-width blocks reach the viewport edges with
negative margins while their content keeps the inset. Core moves the top and
bottom inset to `.wp-site-blocks`, a wrapper only block themes render, so
`src/styles/components/_root-padding.scss` puts it back on `body` using
core's `--wp--style--root--padding-*` properties.

The templates put `is-layout-constrained has-global-padding` on the element
that directly wraps the content. On a single post or page that is the
`<article>` around the title, `the_content()` and the page links, so blocks
inside it get the content width, `alignwide` blocks the wide width and
`alignfull` blocks the full viewport width. On listings it is `<main>`, which
constrains each post to the content width. The header uses the same classes,
so the site title lines up with the content column.

Callout inherits typography and text color, and uses the same spacing preset
for its inset. Its leading border and paragraph spacing belong to the block;
its editor-only minimum height keeps an empty message editable.

The pattern and Disclosure Group use native block markup. Core owns the
Group layout, Details appearance, and button styling. The Disclosure Group
uses the existing `wp-element-button` class for its frontend button and
adds no stylesheet.

`header.php` starts with a "Skip to content" link to `#main`. Its styles live
in `src/styles/components/_skip-link.scss` and reach the frontend through
`build/styles/main.css`: hidden until it receives keyboard focus, then shown
at the top of the page. (WordPress prints `theme.json` custom CSS only for
block themes, so it can't hold these rules.) `style.css` holds only the theme
header and is not enqueued.
