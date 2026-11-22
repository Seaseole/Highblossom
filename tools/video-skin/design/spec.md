# Highblossom player skin — design spec

Direction comes from the repo's `DESIGN.md` (design language v1, `ui` token layer)
and the approved feature plan (`specs/001-videojs-player/plan.md`). The player is
a **photographic surface** in the sense of the `.hb-hero` exception: controls and
type sit over unknown video, so ink is fixed light and contrast is carried by
scrims, never by theme-flipping text. Video skins keep dark controls in both
color schemes (Video.js docs), which matches the v1 dark tokens.

Items marked **derived** are execution details decided from the tokens above;
everything else is taken directly from DESIGN.md.

## Layout and control order

Keep the Scaffold layout and source order unchanged (focus order = visual order):

- Top bar: title (left, ellipsized) · AirPlay · Cast · PiP · Fullscreen (right).
- Center cluster (container ≥ 22.5rem, fine pointer): seek −10 · big play · seek +10.
- Bottom: full-width time slider (chapters + thumbnail preview supported), then
  one row — play · mute (+ vertical volume popover) · time group (left);
  captions · settings menu (quality / audio / speed / captions) (right).
- Keep error dialog, hotkeys, gestures, status announcer, and all indicators.
- Live sources: same skin; the runtime adds the live feature and a live button
  slot only when the stream is live (Phase 2), styled by the same tokens.

## Color and surfaces (always dark over video)

| Role | Value | Source |
|---|---|---|
| Frame ground | `#000` behind video, frame radius 16px | `ui-lg` (cards) |
| Scrim | `#0a0a0f` gradients, bottom ≈ 86% → transparent | `ui-bg` dark + hero scrim pattern |
| Ink | `#fafafa`; muted `rgba(250,250,250,.72)`; faint `.55` icons only | `ui-text` dark / hero on-muted |
| Accent | `#dc2626`, hover `#b91c1c`, ink on accent `#ffffff` | `ui-accent*` — one accent, only on actionable things |
| Popup / menu / tooltip surface | `#121218` solid, hairline `rgba(255,255,255,.07)` | `ui-surface` dark + `ui-line` dark |
| Button hover fill | `rgba(255,255,255,.12)` | derived from `ui-on-panel-line` family |
| Slider track / buffer | `rgba(255,255,255,.22)` / `.38` | derived |
| Live dot | `--media-live-color` (kept) | scaffold token |

No backdrop blur (v1 "Don't"); separation comes from solid surfaces + hairlines.
Forced-colors and prefers-contrast blocks from Scaffold are preserved.

## Type

- Geist 400/500/600/700, self-hosted (`/fonts/geist-*.woff2`), stack
  `"Geist", ui-sans-serif, system-ui, sans-serif`. **Derived:** the skin declares
  the stack only; the host page loads the fonts (already does).
- Menu / tooltip / button labels: 13px/18 weight 400–500 (`text-ui-sm`).
- Title: 15px/22 weight 500 (`text-ui-md`).
- **Derived:** time values and slider preview time use Geist Mono 500, 12px,
  tabular-nums — time is data, and mono keeps the bar from jittering.

## Shape

From the v1 radius ramp, nothing off-ramp:

- Frame 16 (`ui-lg`) · popups/menus/dialog 12 (`ui-md`) · buttons 8 (`ui-sm`) ·
  menu items 6 (`ui-xs`) · slider track/fill/thumb pill · badges pill.
- **Derived:** center play is a 58px accent circle (the one brand moment),
  white icon; bottom-bar play stays a ghost button. Hover → `#b91c1c`.

## Slider

- Track 5px pill, grows to 7px on hover/drag (**derived**); accent fill, white
  buffer band, 13px white thumb with `ui-sm`-level shadow, scale 0 → 1 on
  hover/drag/focus (**derived**, YouTube-style affordance).
- Chapter segments and thumbnail preview keep Scaffold geometry; preview
  thumbnail radius 8 (`ui-sm`).

## Motion

Map the v1 durations/ease onto the skin's motion tokens; preferences.css
collapses them under reduced motion (kept as-is):

- `--media-duration-fast: 120ms`, `--media-duration: 180ms`,
  `--media-duration-slow: 240ms`, dialog/enter 320ms.
- `--media-ease: cubic-bezier(.22,1,.36,1)` (`--ease-ui-out`).
- **Derived:** buttons transition background/color 120ms; controls auto-hide
  fades 180ms; popups scale .95 + 4px translate + fade 180ms; no blur on
  enter/exit (v1 no-blur rule) — `--media-hidden-popup-blur: 0px`.
- One entrance, no staggers.

## Accessibility (kept from Scaffold, restyled only)

- Focus ring: 2px `#dc2626` outline, offset 2px (accent ring = `ui-focus` role).
- All `data-*` state styling, container queries (`media-root`), RTL rules,
  forced-colors and reduced-transparency fallbacks preserved.
- Hit areas: 32px buttons with the coarse-pointer −3px expansion kept.

## Out of scope

Audio preset, live-video preset chrome, new controls, icon redraws (Scaffold's
line icon set is kept, registered under the `highblossom` family).