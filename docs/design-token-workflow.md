# Design Token Workflow

WP TW Theme is a neutral shell. It exposes CSS variables that a project can
override.

Recommended workflow:

1. Create a project `DESIGN.md`.
2. Describe the identity, audience, tone, colors, typography, spacing, and shape.
3. Convert the reusable decisions into CSS variable overrides.
4. Keep project-specific CSS in a child theme, copied project theme, or site stylesheet.
5. Keep WP TW Theme generic.

## What Belongs In The Theme

```text
neutral defaults
semantic CSS variables
classic WordPress templates
Tailwind layout utilities
theme.json editor defaults
customization docs
```

## What Belongs In The Project

```text
real brand colors
real typography choices
logos and assets
project components
site-specific CSS
CodeStore views
content model decisions
```

## Mapping DESIGN.md To CSS Variables

Example:

```text
Background: #111827
Surface:    #1f2937
Text:       #f9fafb
Muted:      #9ca3af
Border:     #374151
Accent:     #f97316
```

Becomes:

```css
:root {
  --wp-tw-color-background: #111827;
  --wp-tw-color-surface: #1f2937;
  --wp-tw-color-text: #f9fafb;
  --wp-tw-color-muted: #9ca3af;
  --wp-tw-color-border: #374151;
  --wp-tw-color-accent: #f97316;
}
```

## Tailwind And Tokens

Use Tailwind utilities for:

```text
layout
spacing
grid
flex
responsive behavior
simple sizing
```

Use CSS variables for:

```text
brand colors
surface colors
text colors
borders
radii
content width
```

This avoids hardcoding project identity into template utility classes.

