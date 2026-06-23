# Example Design Profile

This is a neutral example for projects using WP TW Theme.

Use a project `DESIGN.md` to describe the visual identity in human-readable
terms before turning those decisions into CSS variables.

## Identity

```text
Name: Example Project
Tone: Clear, practical, calm
Audience: Readers, customers, or users who need a fast content-focused site
```

## Colors

```text
Background: #f8fafc
Surface:    #ffffff
Text:       #020617
Muted:      #475569
Border:     #e2e8f0
Accent:     #2563eb
```

Suggested CSS variables:

```css
:root {
  --wp-tw-color-background: #f8fafc;
  --wp-tw-color-surface: #ffffff;
  --wp-tw-color-text: #020617;
  --wp-tw-color-muted: #475569;
  --wp-tw-color-border: #e2e8f0;
  --wp-tw-color-accent: #2563eb;
}
```

## Typography

```text
Body: system sans-serif
Headings: system sans-serif
Body size: 1rem
Line height: 1.6
Heading weight: 700
```

## Layout

```text
Content width: 48rem
Wide width: 72rem
Shell spacing: use responsive Tailwind utilities in templates
```

Suggested CSS variables:

```css
:root {
  --wp-tw-content-narrow-width: 48rem;
  --wp-tw-content-width: 72rem;
}
```

## Shape

```text
Card radius: 0.5rem
Button radius: 0.5rem or 999px, depending on project tone
```

Suggested CSS variables:

```css
:root {
  --wp-tw-radius-card: 0.5rem;
}
```

## Component Notes

```text
Header: surface background, bottom border
Footer: surface background, top border
Cards: surface background, border, project radius
Links: accent color with underline for content links
Muted text: use for metadata, nav, and footer copy
```

