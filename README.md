# WP TW Theme

Minimal classic WordPress theme that uses the generic Tailwind utility pack from WP Lazy Lib.

This theme is intentionally thin:

- templates contain most layout utility classes directly in markup;
- `style.css` contains theme metadata and small WordPress/content defaults;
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
- Custom logo support.
- Featured image support.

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
  @apply border-b border-slate-200 bg-white;
}
```

Use utilities in markup and normal CSS for composition:

```php
<header class="site-header border-b border-slate-200 bg-white">
```

```css
.site-header {
  border-bottom: 1px solid var(--site-border-color);
}
```

## License

GPL-2.0-or-later.
