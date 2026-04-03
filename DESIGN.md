# Design System Specification: The Solar Authority (TSIA)

## 1. Overview & Creative North Star
### The Creative North Star: "The Luminary Editorial"
This design system moves away from the utilitarian, "utility-bill" aesthetic common in the energy sector. Instead, it adopts the persona of a high-end financial editorial—combining the prestige of a national trade association with the forward-looking optimism of renewable technology.

To break the "template" look, we employ **Intentional Asymmetry** and **Tonal Depth**. We prioritize breathing room over information density, treating every interface as a curated canvas. The goal is to convey "Trust" through sophisticated whitespace and "Innovation" through glassmorphism and layered surfaces.

---

## 2. Typography

The typography strategy creates a high-contrast hierarchy that feels both authoritative (for policy and data) and modern (for tech and growth).

- **Display & Headlines (Manrope):** Chosen for its geometric precision and modern "tech-sector" feel. Use `display-lg` for impactful solar statistics and `headline-md` for section titles.
- **Titles & Body (Inter):** A workhorse for readability. Inter’s tall x-height ensures that complex energy data remains legible even at `body-sm`.
- **Labels (Public Sans):** Used for metadata, solar panel specs, and "live" energy tickers. It provides a clean, neutral balance to the more expressive Manrope.

**Identity Through Scale:** Use extreme scale differences. A `display-lg` headline paired with a `body-md` description creates an editorial, "prestige" feel that standard "medium-on-medium" layouts lack.

---

## 3. Color Palette & Logic

The palette is rooted in nature but refined for a corporate context. It uses deep, authoritative greens and sun-drenched golds, supported by a sophisticated "Cool-Slate" neutral foundation.

### Core Colors
| Token | Hex Value | Description |
| --- | --- | --- |
| `primary` | `#0d631b` | Main brand color, deep green. |
| `primary-container` | `#2e7d32` | Secondary brand color, lighter green. |
| `secondary` | `#795900` | Accent gold/brown. |
| `secondary-container` | `#fec330` | Sun-drenched gold accent. |
| `tertiary` | `#434ca5` | Deep slate/blue. |
| `tertiary-container` | `#5c65c0` | Slate/blue accent. |
| `background` | `#f4faff` | Main background color. |
| `on-surface` | `#111d23` | Default text color mapping to pure black alternative. |

### Surface Hierarchy & Nesting
Treat the UI as physical layers of frosted glass and premium paper. Use the following hierarchy for containers and elements:

1. **Base:** `surface` (`#f4faff`) – The vast, open sky background.
2. **Sectioning:** `surface-container-low` (`#e9f6fd`) – Subtle grouping for secondary content.
3. **Prominence:** `surface-container-highest` (`#d7e4ec`) – For interactive elements requiring immediate focus.
4. **Cards/Lifts:** `surface-container-lowest` (`#ffffff`) – Used for lifted cards on top of other surfaces.

---

## 4. Elevation & Depth

Depth in this system is achieved through **Tonal Layering**, not shadows.

- **The Layering Principle:** Place a `surface-container-lowest` (`#ffffff`) card on a `surface-container-low` (`#e9f6fd`) background. This creates a "soft lift" that feels architectural rather than digital.
- **Ambient Shadows:** When a float is required (e.g., a primary mobile CTA), use:
  `box-shadow: 0 20px 40px rgba(17, 29, 35, 0.06);` (shadow is a tinted version of `on-surface` (`#111d23`) at very low opacity).
- **The Ghost Border Fallback:** If accessibility requires a container edge, use the `outline-variant` (`#bfcaba`) at **15% opacity**. High-contrast, 100% opaque borders are strictly forbidden.

---

## 5. UI Elements

### The "No-Line" Rule
**Explicit Instruction:** Designers are prohibited from using 1px solid borders for sectioning or containment. Boundaries must be defined solely through background color shifts or subtle tonal transitions.

### The "Glass & Gradient" Rule
- **Glassmorphism:** For floating navigation or modal overlays, use `surface` at 70% opacity with a `24px` backdrop-blur.
- **Signature Gradients:** For primary CTAs and Hero backgrounds, use a linear gradient: `primary` (#0d631b) to `primary-container` (#2e7d32) at a 135-degree angle. This adds "soul" and prevents a flat look.

### Buttons
- **Primary:** Gradient of `primary` to `primary-container`. `9999px` (Full) roundedness. No border. On hover, primary buttons should scale 2% (`scale: 1.02`) and increase shadow diffusion.
- **Secondary:** `surface-container-highest` background with `on-surface` text.

### Cards & Lists
- **The Rule:** No dividers. Use `24px` to `48px` of vertical whitespace to separate items.
- **Structure:** Cards should use `surface-container-lowest` backgrounds. For solar yield data, use a `secondary-container` (`#fec330`) accent bar (2px thick) at the very top of the card to indicate "active" or "positive" trends.

### Professional Input Fields
- **Style:** Minimalist. No background color (transparent). Only a bottom border using `outline-variant` at 20% opacity. Upon focus, the border transitions to `primary` (`#0d631b`) and the label shifts to `label-sm` in `primary` color.

### Custom Component: The "Yield Gauge"
A specialized component for solar installers. A semi-circular progress bar using `secondary` (`#795900`) for the track and `secondary-container` (`#fec330`) for the progress, signifying sun-to-energy conversion.

---

## 6. Do's and Don'ts

### Do:
- **Use Asymmetric Grids:** Align a large headline to the left but push the body text to a 2-column offset on the right to create professional tension.
- **Embrace Whitespace:** If you think there is enough space, add 16px more. Space is the primary indicator of a "Premium" brand.
- **Use Tinted Imagery:** All photography of solar arrays should have a very subtle `primary` tint in the shadows to unify the photo with the brand palette.

### Don't:
- **Don't use pure black:** Use `on-surface` (`#111d23`) for text. Pure black (`#000`) feels "cheap" and vibrates against the surface colors.
- **Don't use default shadows:** Never use `rgba(0,0,0,0.5)`. It creates a "dirty" look.
- **Don't crowd the margins:** Ensure a minimum page margin of `32px` on mobile and `120px` on desktop. Editorial layouts need room to breathe.
- **No Sharp Corners:** Avoid the `none` roundedness setting. Even "square" elements should have the `sm` (0.125rem/2px) radius to feel approachable and modern. General elements use a `ROUND_FOUR` (4px to 8px range) approach depending on size.
