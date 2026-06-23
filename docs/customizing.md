# Customizing WP TW Theme

WP TW Theme is intended to be customized through CSS variables and normal
WordPress project structure.

## Override Tokens

Add overrides from a child theme, copied project theme, or site-specific
stylesheet:

```css
:root {
  --wp-tw-color-background: #0f172a;
  --wp-tw-color-surface: #111827;
  --wp-tw-color-text: #f8fafc;
  --wp-tw-color-muted: #cbd5e1;
  --wp-tw-color-border: #334155;
  --wp-tw-color-accent: #38bdf8;
  --wp-tw-radius-card: 0.75rem;
  --wp-tw-content-width: 76rem;
}
```

## Keep Tailwind For Layout

The theme still uses Tailwind utilities for layout and responsive behavior:

```php
<div class="mx-auto flex items-center justify-between gap-6 px-4 py-5">
```

Avoid replacing every layout utility with custom CSS unless the project needs a
more opinionated theme.

## Avoid Editing Upstream For Branding

Do not put project-specific colors, assets, copy, analytics, consent behavior,
or custom content models into the upstream theme.

Use the upstream theme as a neutral base, then adapt it at the project layer.

## Child Theme Or Copied Theme

Use a child theme when:

```text
you want to keep receiving upstream theme updates
you only need CSS and small template overrides
```

Use a copied project theme when:

```text
the site needs substantial template changes
the project has a distinct visual system
the theme will evolve independently
```

