# Feature Plan — Highblossom Video Player (Video.js 10 + custom skin)

**Created:** 2026-11-11 · **Status:** complete
**Scope decisions confirmed by user:**
1. Video.js covers **uploaded files, direct MP4/WebM URLs, HLS (.m3u8) and DASH (.mpd) streams**. YouTube/Vimeo/Dailymotion/Facebook keep their current iframe/facade embeds (preserves the deliberate YouTube click-to-play facade: fast first paint, no consent cookies before click).
2. Skin is built with the **official workbench** (`npx @videojs/cli skin create`), designed from DESIGN.md tokens, then ported into the repo's Vite build.

---

## 1. Goal

One branded player — the "Highblossom skin" — that plays any direct file or adaptive stream in three surfaces:

| Surface | Where | Behavior |
|---|---|---|
| Admin inline preview | `/admin/posts/create` + edit, video block card | Mounts as soon as a valid source is detected/uploaded. Never autoplays. |
| Admin modal preview | Block builder "Preview" modal | Mounts on open, fully destroyed on close. |
| Public blog | `/blog/{slug}` video blocks | Poster facade paints instantly; player chunk loads and plays on click. Survives `wire:navigate`. |

## 2. Current state (evidence)

- **Block schema:** `packages/ContentBlocks/src/Blocks/VideoBlock.php` — fields `src, type, poster, autoplay, controls, class`. Detection (`detectSourceType`, line 94) knows YouTube/Vimeo/Dailymotion/Facebook/local/direct; **no HLS/DASH**. Validation (line 26) is `nullable|string` — **no URL scheme allowlist**.
- **Public render:** `packages/ContentBlocks/resources/views/video.blade.php` — platform iframes (lines 10–83, YouTube facade 10–47), native `<video>` for local/direct/unknown (lines 84–94). Rendered via `@block` directive in `resources/views/blog/show.blade.php`; public pages use `wire:navigate`.
- **Second detection path (must stay in sync):** `app/Services/VideoSourceDetector.php` + `app/Enums/VideoSourceType.php` (cases `LOCAL_FILE`, `YOUTUBE`, … `DIRECT_URL`; `usesIframe()`, `label()`), consumed by `BlockBuilder::detectVideoUrl()` (`app/Livewire/BlockBuilder.php:364`).
- **Admin inline editor:** `resources/views/livewire/block-builder/fields.blade.php:218–275` — URL/upload modes; preview shows iframe for platforms (266–270) or native `<video :src="mediaSrc(...)" controls>` (271–273).
- **Admin modal preview:** `resources/views/livewire/block-builder.blade.php:202` — `x-html="previewHtml"` fed by `BlockBuilder::renderPreview()` (line 395) through the production `BlockRenderer`. Alpine state lives in `blockBuilder` (`resources/js/admin.js:1232`); `openPreview`/`closePreview` at admin.js:1884–1894.
- **Uploads:** `BlockBuilder::uploadVideo()` (line 284) stores to `temp` disk, FFmpeg poster at 1s, dispatches `video-uploaded`; `app/Actions/Content/RelocateTempUploadsAction.php` moves video + poster to public on save. `MediaUrl::asset()` resolves paths (incl. `temp://`) to browser URLs. R2/object storage handled by the same resolver — unchanged by this feature.
- **Frontend wiring:** Vite entries in `vite.config.js:10–22`. Public Alpine registrations queue onto Livewire's Alpine (`resources/js/site-alpine.js:7–17`); admin registers directly in `alpine:init` (admin.js:209). No player library exists today.
- **Design tokens:** DESIGN.md v1 — `ui-accent #dc2626`, hover `#b91c1c`, deep neutrals, Geist + Geist Mono (self-hosted, `public/fonts`), one-accent rule, visible hover/focus transitions.

### Observed existing defect (fix included, Phase 5)
Alpine does **not** initialize components inside `x-html` content. In the preview modal today, the YouTube facade's `@click.prevent` never binds — clicking it navigates the admin page away to youtube.com. The player runtime below is imperative (no Alpine dependency), which sidesteps this class of bug; Phase 5 also adds `Alpine.initTree()` on the injected preview container to repair the platform facades.

## 3. Architecture

### 3.1 Library: Video.js 10, docs-first
- `videojs/skills` is a set of **agent skills**, not the library. Install with `npx skills add https://github.com/videojs/skills`, then follow its hard rule: **never write install/API code from memory** — run `npx @videojs/cli agents init` and read the bundled docs at `node_modules/@videojs/html/docs/llms.txt` (installation, media sources, autoplay, skins, bundlers) before coding.
- Package: **`@videojs/html`** (custom elements + `createPlayer` factory). The npm package `video.js` is v8 — do not install it; no `videojs()`, `data-setup`, or `registerPlugin` anywhere.
- Media elements (verify exact imports against bundled docs in Phase 0): progressive `video`, `hlsjs-video` (hls.js, adaptive HLS), `native-hls-video` (Safari fallback), `dash-video` (dash.js). Adapter dependencies (hls.js / dash.js) installed as the docs name them.
- **Adapter code-splitting:** core + progressive + HLS in the lazy player chunk; the DASH adapter is `import()`-ed only when a DASH source mounts (dash.js is heavy).

### 3.2 Skin: "Highblossom"
- Scaffold: `npx @videojs/cli skin create tools/video-skin --name highblossom` (Node 24 present). Dev-only workbench project, excluded from deploy; the shipped artifact is the ported source.
- `tools/video-skin/design/spec.md` written from DESIGN.md and confirmed once before styling (skill rule):
  - `--media-accent-color` → `#dc2626`, hover `#b91c1c`; accent only on interactive elements/progress (one-accent rule).
  - Deep-neutral control surfaces over video, high-contrast ink; no middle grays.
  - Geist for labels; **Geist Mono `tabular-nums`** for time/duration.
  - State styling via `data-*` attributes (`data-paused`, …), sizing via container queries, motion tokens collapsing under `prefers-reduced-motion`.
  - Preserve built-in error dialog, hotkeys, gestures, status announcer.
- Ported to `resources/css/video-skin.css`, imported by the lazy runtime (styles arrive with the player; zero cost on video-less pages). CSS scoped under the player root so the **unlayered admin.css trap** cannot leak in or out.

### 3.3 Runtime: tiny bootstrap + lazy imperative core
No Alpine component — one imperative runtime works identically in server HTML, Alpine `x-if` templates, and `x-html`-injected modal HTML.

- **`resources/js/video-player.js`** (small; imported by `site-alpine.js` and `admin.js`):
  - `Map<Element, handle>` of mounted players; `scan(root)` finds `[data-hb-player]` placeholders.
  - `MutationObserver` on `body`: mount added placeholders, **destroy removed ones**; watch `data-src` changes on eager mounts → remount.
  - Click delegation on `[data-hb-player-play]` → lazy `import('./video-player/runtime.js')` → mount + play (public facade).
  - Placeholders with `data-hb-player-eager` (admin) mount on intersection, without playing.
  - `livewire:navigated` → destroy all, rescan (SPA body swap).
  - Exposes `window.HBVideoPlayer = { refresh(root), destroyAll() }` for explicit modal calls.
- **`resources/js/video-player/runtime.js`** (lazy chunk): registers `@videojs/html` elements, imports skin CSS, builds the player per placeholder via `createPlayer` with config read from `data-*` attributes; owns loading/error states and `destroy()`.
- **Player UX:** play/pause, seek + buffered, time/duration (Geist Mono), volume + mute, rate menu, HLS quality menu, PiP, fullscreen, keyboard shortcuts, live badge for live HLS (no seek bar). Error state: plain-language message + retry + source link (CORS/mixed-content aware). Loading: spinner over poster.
- **Autoplay:** public honors the block's `autoplay` attribute only as **muted + playsinline**; default off. Admin never autoplays.

### 3.4 Server-side changes
- `app/Enums/VideoSourceType.php`: add `HLS = 'hls'`, `DASH = 'dash'` (+ `label()`, `usesIframe() === false`).
- `app/Services/VideoSourceDetector.php`: detect `.m3u8` / `.mpd` (query-string tolerant) and MIME `application/vnd.apple.mpegurl`, `application/x-mpegURL`, `application/dash+xml`.
- `VideoBlock.php`: mirror detection in `detectSourceType()`; pass `kind` + `mime` to the view; **harden validation** — `src`/`poster` max 2048 + scheme allowlist (`http`, `https`, `temp`, app-relative paths); reject `javascript:`, `data:`, `vbscript:`, etc.
- New shared partial `packages/ContentBlocks/resources/views/partials/player.blade.php` (plain `@include`, **not** a component tag with `:expr` — Blade compile trap): wrapper `[data-hb-player]` carrying **individual `data-*` attributes escaped with `{{ }}`** (never `@json` — local PHP ignores `JSON_HEX_QUOT`), poster `<img>` or brand dark surface, play button, `<noscript>` native `<video controls preload="none">` fallback.
- `video.blade.php`: local/direct branch (84–94) → partial; new HLS/DASH branches → partial. **Platform branches untouched.**
- **No server-side fetching of remote URLs, ever.** FFmpeg stays upload-only (no SSRF surface). Streams are URL-only — nothing to relocate on save.

### 3.5 Surface integration
- **Public:** facade → click → chunk + playback. Multiple blocks = independent players. No-JS gets the native fallback; SEO sees poster + link.
- **Admin inline:** `fields.blade.php:271–273` native `<video>` → player partial (eager). `detectVideo()` success and the `video-uploaded` handler call `HBVideoPlayer.refresh()` after `$nextTick` so URL edits remount. `temp://` URLs resolve through the existing `mediaSrc()`/`MediaUrl` path.
- **Admin modal:** `openPreview` → after `previewHtml` set + `$nextTick`: `Alpine.initTree(container)` (facade fix) + `HBVideoPlayer.refresh(container)`; `closePreview` → `HBVideoPlayer.destroyAll()` within container, then clear HTML. Observer is the safety net.
- **Livewire morph safety:** `wire:ignore` on player mount containers in any Livewire-rendered region so morphing never touches player DOM.

## 4. Hazards & mitigations

| Hazard | Mitigation |
|---|---|
| `wire:navigate` body swap leaves orphaned players (double audio) | Destroy on `livewire:navigated` + observer removal hook; verified in test matrix |
| `x-html` modal HTML never boots Alpine | Imperative runtime + explicit `refresh()`; `initTree` fixes platform facades |
| Livewire morph vs custom-element internals | `wire:ignore` on mount containers |
| Unlayered `admin.css` outranks utilities | Skin CSS scoped under player root; display declared in markup |
| `@json`/`:expr` Blade attribute traps | Individual `data-*` attrs, `{{ }}` escaping, plain `@include` partial |
| Cross-origin HLS/DASH without CORS; http stream on https page | Clear player error state with cause hint; documented constraint (browser-enforced, cannot be bypassed) |
| Autoplay blocking | Muted-only autoplay; admin never autoplays |
| Bundle weight on video-less pages | Bootstrap only (~KB) in existing bundles; player + adapters lazy; DASH split further |
| Duplicate detection logic drifting | Enum + detector + VideoBlock updated together in one phase, unit-tested |
| `temp://` uploads | Existing resolution + relocation reused; verified pre-save playback in matrix |
| Version registry append breaks tests | `ApplicationVersion` entry + `ApplicationVersionTest` hard-coded reads updated together |

## 5. Phases (dependency-ordered)

**Phase 0 — Tooling & grounding** (no app code)
1. `npx skills add https://github.com/videojs/skills`; read installed `videojs`, `videojs-skin`, `videojs-ui` SKILL.md + references.
2. `npx @videojs/cli agents init`; read bundled `@videojs/html` docs (installation, media sources, autoplay, skins, bundlers).
3. Install `@videojs/html` + adapter deps exactly as docs name them; verify `exports` keys. `npm run build` stays green.

**Phase 1 — Skin workbench** (needs 0)
4. `npx @videojs/cli skin create tools/video-skin --name highblossom`.
5. Write + confirm `design/spec.md` from DESIGN.md tokens.
6. Implement skin (tokens, `data-*` states, container queries, Geist/Geist Mono, motion tokens; keep error dialog/hotkeys/announcer).
7. Workbench pass: idle/playing/paused/buffering/error/live × sizes × light/dark × reduced motion; typecheck + build; screenshots.

**Phase 2 — Player runtime** (needs 1)
8. Port skin → `resources/css/video-skin.css`.
9. Bootstrap `resources/js/video-player.js` (registry, observer, delegation, eager mount, navigated cleanup, `window.HBVideoPlayer`).
10. Lazy `resources/js/video-player/runtime.js` (createPlayer, adapters, error/loading, destroy).
11. Import bootstrap in `site-alpine.js` + `admin.js`. Harness check: mount/play/destroy loop, chunk loads only on demand.

**Phase 3 — Detection & validation** (needs 0; parallel with 1–2)
12. `VideoSourceType` HLS/DASH cases.
13. `VideoSourceDetector` stream detection.
14. `VideoBlock` detection + view data + scheme allowlist.
15. Player partial + `video.blade.php` swap. Unit tests (local only — tests are gitignored): detection matrix, scheme rejection, render output.

**Phase 4 — Public blog** (needs 2 + 3)
16. Facade → click → play on `/blog/{slug}`; autoplay attr muted-only; independent multi-block players.
17. `wire:navigate` away/back lifecycle verified.
18. No-JS fallback + poster/SEO verified.

**Phase 5 — Admin** (needs 2 + 3)
19. Inline preview swap in `fields.blade.php` + refresh on detect/upload.
20. Modal `openPreview`/`closePreview` refresh/destroy + `Alpine.initTree` facade fix.
21. `wire:ignore` where Livewire morphs; repeated modal cycles leak-free.

**Phase 6 — QA & release** (needs 4 + 5)
22. Full browser sweep per §6 on `https://highblossom.test` (existing server; screenshots fail in-app — use snapshot/evaluate workaround).
23. `php artisan test`, `vendor/bin/pint --parallel` (extracted copy — phar broken locally), `npm run build`.
24. `ApplicationVersion` append + `ApplicationVersionTest` reads together.
25. Short DESIGN.md player-skin section (token mapping + usage rule).

## 6. Test matrix (browser-verified, every affected route)

**Admin create/edit:** mp4 upload → inline play + poster; webm; HLS URL → label + playback; DASH URL; YouTube URL → iframe unchanged; invalid/`javascript:` URL → rejected; modal preview plays, close stops audio, 5× reopen cycles no duplicates; save → temp relocated → public plays; edit existing post; mobile viewport.
**Public blog:** mp4/HLS/DASH facade → click → branded playback; `wire:navigate` away stops audio, back shows fresh facade; two video blocks independent; dark mode; reduced motion; keyboard controls; no-JS fallback; YouTube facade regression (still click-to-play, no cookies before click); Vimeo/Dailymotion/Facebook iframes unchanged.
**Demo streams:** Mux test HLS (`test-streams.mux.dev/x36xhzz/x36xhzz.m3u8`), Akamai DASH test asset, local uploaded mp4.
**Build:** `npm run build` green; player chunk absent from video-less pages' network log.

## 7. Out of scope

Platform unification (YouTube/Vimeo in skin), caption/subtitle upload UI, DRM (Shaka), Mux/analytics integrations, server-side transcoding/ABR ladder generation, media-library video management, embed block changes.

## 8. Open risks

- **v10 adapter maturity:** verified against bundled docs in Phase 0; if an adapter misbehaves, hls.js/dash.js can be driven directly behind the same skin (skin is CSS, portable).
- **dash.js weight:** mitigated by per-source lazy import.
- **Skin CLI availability:** if `skin create` is unsupported by the installed CLI, fall back to the Shadcn source method per the skill (no workbench; verification moves to real pages).