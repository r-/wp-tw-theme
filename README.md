# WP TW Theme

Minimal token-aware classic WordPress theme that uses the generic Tailwind utility pack from WP Lazy Lib.

This theme is intentionally thin:

- templates contain most layout utility classes directly in markup;
- `style.css` contains theme metadata and small WordPress/content defaults;
- semantic CSS variables control shell colors, radii, and content width;
- `theme.json` provides neutral editor-facing defaults;
- repeated or project-specific styling should be normal CSS, not Tailwind `@apply`;
- WP Lazy Lib provides the generic Tailwind baseline and must not be rebuilt for theme-specific classes.

## Requirements

- WordPress 6.0 or newer
- PHP 7.4 or newer
- WP Lazy Lib plugin active

The theme calls:

```php
wp_lazy_lib_enqueue( 'tailwind' );
```

If WP Lazy Lib is missing, the theme still enqueues its own `style.css` and shows an admin notice.

## Features

- Classic PHP theme.
- Responsive header with desktop menu and mobile hamburger menu.
- Registered `primary` navigation menu.
- Styled fallback page-list menu if no menu is assigned.
- Optional right sidebar.
- Basic content typography defaults.
- Semantic design tokens for project-level branding.
- Basic `theme.json` palette, typography, spacing, and layout defaults.
- Custom logo support.
- Featured image support.

## Design Tokens

The theme exposes neutral defaults in `style.css`:

```css
:root {
  --wp-tw-color-background: #f8fafc;
  --wp-tw-color-surface: #ffffff;
  --wp-tw-color-text: #020617;
  --wp-tw-color-muted: #475569;
  --wp-tw-color-border: #e2e8f0;
  --wp-tw-color-accent: #2563eb;
  --wp-tw-radius-card: 0.5rem;
  --wp-tw-content-width: 72rem;
}
```

Tailwind utilities are still used for layout and spacing. Brand decisions should
usually be made by overriding CSS variables from a child theme, copied project
theme, or site-specific stylesheet.

## Design Workflow

Start each project with a human-readable graphical profile, then convert the
important decisions into CSS variable overrides.

See:

```text
docs/DESIGN.example.md
docs/design-token-workflow.md
docs/customizing.md
```

## Sidebar Control

The right sidebar is active by default.

To disable it for a single post or page, add this custom field:

```text
right-sidebar = no
```

These values also disable it:

```text
false
0
off
```

## Development Notes

Do not use Tailwind build-only syntax in `style.css`:

```css
/* Not valid unless this file goes through a Tailwind build. */
.site-header {
  @apply border-b px-4 py-5;
}
```

Use utilities in markup and normal CSS for composition:

```php
<header class="wp-tw-site-header border-b">
```

```css
.site-header {
  border-bottom: 1px solid var(--wp-tw-color-border);
}
```

Keep project-specific branding outside the upstream theme. This theme should
remain a neutral shell.

## License

GPL-2.0-or-later.
