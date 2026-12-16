# Qelvo documentation

Each page covers one part of the theme. Start with Getting started if you are
creating a new theme from Qelvo.

| Page | Read it to |
| --- | --- |
| [Getting started](getting-started.md) | Create a theme from Qelvo, rename it, build it and activate it. |
| [Architecture](architecture.md) | See how source files become `build/` and how PHP loads them, add a PHP class, or use a Composer library. |
| [Patterns and blocks](patterns.md) | Add a pattern, find where custom blocks go, hide blocks from editors, or move a site from an earlier Qelvo release. |
| [Theme](theme.md) | Change templates, template parts, menus, global styles, design tokens or content widths. |
| [Quality](quality.md) | Run the linters, unit tests and browser tests, or see what CI checks. |
| [Translations](translations.md) | Update `qelvo.pot` and ship translation files. |
| [Deploy](deploy.md) | Get a theme built from Qelvo onto a server. |

## Keeping the docs current

- A pull request that changes how the theme is used updates the matching page
  in the same pull request.
- Each topic is described on one page. Other pages link to it.
- Prefer a link to a source file over a copy of code that may change.
- Commands in the docs must run as written.
- Split a page into a folder of pages only when it grows past about 300 lines.
