# Glass Cutting Optimizer — Rust Desktop App Plan v2

Revised plan merging the v1 MVP (based on the CutWize calculator) with the advanced features expected from CrystalCAM-class software. Target: Rust-only desktop application, Windows x64 first.

## 1. Overview

**Goal:** A desktop application, written entirely in Rust, that optimizes glass sheet cutting layouts under guillotine constraints, minimizes waste, manages stock and remnants, and produces shop-floor output (cut sequences, labels, reports) with a later path to CNC/G-code.

**Users:** glass fabrication shops, glazing and mirror workshops, window and door manufacturers, automotive glass shops.

**Reference points:**

- CrystalCAM (crystalcam.tr): optimization, stock, labels, post-processor, Low-E scoring, DXF shapes.
- CutWize glass calculator: the simple sheet-mode MVP. Its algorithms (shelf packing, empty-rectangle detection) are textbook; implement them from scratch rather than porting its JavaScript.
- PackingSolver (MIT, C++): state-of-the-art guillotine solver, rooted in the 2018 ROADEF/EURO glass cutting challenge. Use as a benchmark and design reference.
- `bin-packing` crate (Rust): baseline heuristics to compare against. Verify its license and quality before depending on it.

## 2. Corrections to the v1 plan

| v1 issue                                                             | v2 decision                                                                                                                                        |
| -------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- |
| Kerf defined but never used in the algorithm                         | Kerf becomes a per-machine setting, default 0 (glass is scored and snapped). Add trim, minimum strip width, break distance and grinding allowance. |
| Offcuts from maximal empty rectangles overlap, so areas double-count | Derive free rectangles from the guillotine cut tree. They are disjoint and match physical reality.                                                 |
| `f64` geometry                                                       | Integer geometry (1/100 mm) internally; convert at the UI edge.                                                                                    |
| Rotation, multi-stock, multi-material out of scope                   | In scope. Rotation is on by default; jobs split automatically by glass type and thickness.                                                         |
| Debounced auto-calculate on the UI thread                            | Worker thread with cancel, time budget and best-so-far streaming.                                                                                  |
| `epi` crate, `tiny-skia` for SVG                                     | `eframe` only; write SVG directly; add a PDF crate.                                                                                                |
| Success criteria say "optimal"                                       | Say "valid and good"; the shelf baseline is greedy.                                                                                                |
| "Wood-grain glass" wording                                           | "Patterned or coated glass: orientation lock".                                                                                                     |

## 3. Scope tiers

- **v1.0 (usable in a shop):** project files, multiple stock sizes, rotation, shelf and guillotine heuristics, trim and break-distance rules, results and canvas, undo/redo, CSV/SVG/PDF export, cut sequence sheet, Windows x64 installer.
- **v1.5 (production workflow):** material library and remnant inventory, commit-job, labels, Excel/CSV import with column mapping, pattern merging, defects, scenario comparison, cost reports.
- **v2.0 (sophisticated and CNC-ready):** anytime tree-search optimizer, DXF import/export, shapes and notches, Low-E scoring paths, post-processor and G-code, simulation, auto-update.

## 4. Functional specification

### 4.1 Projects

- New, open, save, save as, recent projects (last 10).
- Format: versioned RON (human-readable) with a migration step per format version; optional JSON export.
- Autosave to a recovery file; offer recovery after a crash.
- Undo/redo for every edit via a command stack.
- Scenarios: duplicate the current setup with different settings and compare results side by side.

### 4.2 Materials and stock

- Material library (SQLite): glass type, thickness, colour, coating (including coating side), density, price per m².
- Stock sheets per material: size, quantity on hand, cost, supplier.
- Remnant inventory: size, material, location tag. Remnants are used before full sheets (configurable priority).
- Quick-select common sizes (for example 2440×1220, 3000×1500, 6000×3210 mm).
- Unit system: metric or imperial, per project, with fraction input (`12 3/8`) and expression input (`1200-2*4`).
- Job is split automatically into one optimization per material and thickness.

### 4.3 Parts list

- Spreadsheet-style table: label, width, height, quantity, material, rotation (allowed / locked), edge work, order reference, priority, notes.
- Keyboard navigation, multi-select, duplicate, drag-reorder, sort, filter.
- Paste from clipboard (tab-separated), drag-and-drop CSV/Excel with column mapping and per-cell error highlighting.
- Validation: part larger than every sheet (suggest rotation or a larger sheet), zero or negative sizes, missing material.
- Part sets: link parts that must be cut together (insulated units, laminated plies).
- Capacity target: smooth at 10,000 parts.

### 4.4 Cutting constraints

- Trim per side (top, bottom, left, right).
- Kerf (default 0), minimum strip width, break distance, grinding allowance per edge.
- Stage limit: 2, 3 or 4 stages; first-cut direction: horizontal, vertical or automatic.
- Minimum offcut thresholds: minimum width, minimum length, minimum area (configurable, replaces the single 300 mm rule).
- Defect zones per sheet (rectangles parts must avoid).
- Orientation lock for patterned glass and coating side.

### 4.5 Optimization

- Strategies: shelf baseline, guillotine heuristics (best area fit, best short side fit, and others), multi-start randomized search, then anytime tree search in v2.0.
- Objectives: fewest sheets, least waste, largest single remnant, fewest cuts, shortest total cut length, or a weighted combination.
- Time budget (default 5 s, adjustable), seed stored in the project for reproducibility.
- Parallel multi-start via `rayon`; progress, best-so-far and cancel in the UI.
- Pattern merging: identical sheet layouts grouped as "run ×N".
- Order awareness: keep parts of one order on the same sheet where possible; priorities and due dates.
- Filler parts: fill leftover space with user-defined stock sizes.

### 4.6 Layout editing

- Drag parts, pin and lock parts, then re-optimize only the unlocked remainder.
- Manual cut-tree editing with live waste recalculation.
- Independent layout validator (overlaps, bounds, quantities, guillotine validity, constraint checks). Run after every optimization and manual edit.

### 4.7 Visualization

- Canvas per sheet: sheet boundary, coloured parts with labels and sizes, waste hatched, offcuts outlined, defect zones, trim margins.
- Toggles: labels, cut sequence numbers, cut direction arrows, rulers, grid.
- Zoom, pan, fit to window, zoom to selected part, minimap.
- Selection sync between canvas and parts table.
- Measure tool.
- Sheet tabs or next/previous for multi-sheet jobs; pattern-run badge (×N).

### 4.8 Results

- Sheets needed (per material), total waste %, reusable offcut area, used area, cut count, total cut length.
- Cost: material cost, waste cost, optional labour; quote summary.
- Comparison view for scenarios.

### 4.9 Shop-floor output

- **Cut sequence sheets:** step-by-step guillotine instructions per sheet (cut number, direction, position, resulting strip).
- **Labels:** per part, with Code128 or QR code, order, size, edge work, sheet and position; sized for label printers via PDF.
- **Reports:** PDF with summary, all sheet diagrams, cut sequences and remnants; print preview.
- **Exports:** CSV cut list, SVG and PNG diagrams, DXF layouts (v2.0), JSON.
- Clipboard copy of the results summary.

### 4.10 Job completion

- **Commit job:** deducts used sheets from stock, adds resulting remnants to inventory, records the job in history.
- Job history with search; reopen a past job as a new scenario.

### 4.11 CNC and CAD (v2.0)

- DXF import: rectangles first, then arbitrary closed shapes.
- Shape library, notches and cutouts, polygon offsetting for tool compensation.
- Cut ordering and toolpath generation; lead-in and lead-out.
- Low-E scoring and deletion paths.
- Scriptable post-processor producing machine-specific G-code; simulation view before export.
- Decide target machine and controller before starting this tier.

### 4.12 Settings

- Defaults: units, trim, kerf, thresholds, time budget, objective.
- Appearance: theme (dark/light), part colour palette, UI scale, language.
- Behaviour: auto-run on change (off for large jobs), autosave interval, portable mode.
- Machine profiles and label templates.
- Window layout and docking state remembered between runs.

## 5. Data model

All lengths are integers in 1/100 mm. Areas are `i64` in square 1/100 mm and converted for display.

```
Project
├── format_version, created_at, modified_at
├── unit_system: Metric | Imperial
├── settings: CuttingSettings
│   ├── trim: {top, bottom, left, right}
│   ├── kerf, min_strip_width, break_distance, grinding_allowance
│   ├── stage_limit: 2 | 3 | 4, first_cut: Horizontal | Vertical | Auto
│   ├── min_offcut: {width, length, area}
│   └── objective, time_budget_ms, seed
├── materials: Vec<Material>      (type, thickness, colour, coating, price)
├── stock: Vec<StockSheet>        (material_id, w, h, qty, cost, is_remnant)
├── parts: Vec<Part>
│   └── Part { id, label, w, h, qty, material_id, rotation: Allowed|Locked,
│              edge_work, order_ref, priority, set_id, notes }
└── defects: Vec<Defect>          (stock_id, rect)

Solution
├── jobs: Vec<MaterialJob>        (one per material + thickness)
│   └── SheetLayout {
│         stock_id, repeat_count,
│         cut_tree: CutNode,        // guillotine tree, root = sheet
│         placements: Vec<Placement { part_id, x, y, w, h, rotated }>,
│         offcuts: Vec<Rect>,       // disjoint, from the cut tree
│         waste: Vec<Rect>,
│         metrics }
├── summary: Summary
├── validation: Vec<Issue>
└── stats: { elapsed_ms, strategy, seed, iterations }
```

`CutNode` is either a leaf (part, offcut or waste) or a split with direction, position and two children, which makes cut sequences, offcuts and stage counts straightforward to derive.

## 6. Algorithms

1. **Baseline shelf packing** (v1.0 fallback): flatten parts by quantity, sort by height descending, fill horizontal shelves, open a new sheet when a shelf will not fit. Fast and predictable; used as the comparison floor.
2. **Guillotine heuristics:** maintain disjoint free rectangles; choose placement and split rules (best area fit, best short side fit, shorter-axis or longer-axis split). Honour trim, kerf, minimum strip, rotation and defect zones.
3. **Multi-start search:** randomize part order and rule combinations across threads within the time budget; keep the best by the chosen objective.
4. **Anytime tree search (v2.0):** memory-bounded best-first or beam search over guillotine cut trees, following the published approach behind the ROADEF 2018 winner. Return improving solutions as they are found.
5. **Offcut and waste classification:** read free leaves from the cut tree; leaves meeting the minimum width, length and area are offcuts, the rest are waste. No overlap, no double counting.
6. **Pattern merging:** hash sheet layouts after normalization and group identical ones.
7. **Validator:** independent code path that rechecks every constraint on any solution, used in tests and shown to the user if a problem is found.

## 7. Architecture

Cargo workspace; the GUI is a thin client of headless crates.

```
glasscam/
├─ crates/
│  ├─ gc-geom       # integer rect/polygon math; clipper2-rust for offsets (v2.0)
│  ├─ gc-model      # Project, Solution, CutNode; serde; format migrations
│  ├─ gc-optimizer  # shelf, guillotine, search, objectives, validator
│  ├─ gc-stock      # materials, stock, remnants, jobs (SQLite)
│  ├─ gc-toolpath   # cut ordering, scoring, Low-E (v2.0)
│  ├─ gc-post       # post-processors and G-code templates (v2.0)
│  ├─ gc-io         # CSV/Excel import, DXF, SVG, PDF, labels
│  ├─ gc-cli        # clap-based headless runner for batch and benchmarks
│  └─ gc-app        # eframe/egui desktop application
```

**Threading:** the UI thread never optimizes. A worker receives an immutable snapshot of the project, streams progress and improved solutions over a channel, and honours a cancel flag. Results carry a project revision so stale results are discarded.

**Errors and diagnostics:** `thiserror` in libraries, user-readable messages in the UI, `tracing` logs to a file in the user data directory, and a panic hook that writes a crash report next to the autosave.

## 8. UI layout

```
+----------------------------------------------------------------+
| Menu: File | Edit | Project | Optimize | View | Settings | Help |
+----------------------------------------------------------------+
| Toolbar: Material ▾  Units ▾  Objective ▾  [Optimize] [Cancel]  |
+-----------------+----------------------------+-----------------+
| Left dock       | Center                     | Right dock      |
| - Stock/remnants| Layout canvas              | Results         |
| - Settings      | (sheet tabs, zoom, pan,    | - sheets, waste |
| - Constraints   |  rulers, cut numbers)      | - offcuts, cost |
|                 |                            | - issues        |
+-----------------+----------------------------+-----------------+
| Bottom dock: Parts table (spreadsheet-style)                   |
+----------------------------------------------------------------+
| Status: Ready | last run 45 ms | best of N | validation OK     |
+----------------------------------------------------------------+
```

Panels are dockable and the arrangement is remembered. Command palette and keyboard shortcuts for common actions.

## 9. Technology stack

Crates marked (verify) were suggested from general knowledge; confirm current versions and licenses before adopting.

| Layer           | Crate                                              | Purpose                                  |
| --------------- | -------------------------------------------------- | ---------------------------------------- |
| GUI             | `eframe` / `egui`                                  | Immediate-mode desktop UI, custom canvas |
| Docking, tables | `egui_dock`, `egui_extras` (verify)                | Dockable panels, table widgets           |
| Geometry        | own integer types; `clipper2-rust`                 | Rects, polygon offsets and booleans      |
| Serialization   | `serde`, `ron`                                     | Project files                            |
| Database        | `rusqlite` (verify)                                | Materials, stock, job history            |
| Parallelism     | `rayon`                                            | Multi-start search                       |
| IDs and time    | `uuid`, `chrono`                                   | Part IDs, timestamps                     |
| CLI             | `clap`                                             | Headless mode                            |
| Logging         | `tracing`, `tracing-subscriber`                    | Diagnostics                              |
| Import          | `csv`, an Excel reader such as `calamine` (verify) | Parts import                             |
| DXF             | `dxf`                                              | CAD import and export                    |
| PDF, labels     | `printpdf`, `qrcode`, a Code128 crate (verify)     | Reports and labels                       |
| Images          | `image`                                            | PNG export                               |
| Localization    | `fluent` (verify)                                  | UI languages                             |
| Testing         | `proptest`, `criterion`                            | Property tests, benchmarks               |

## 10. x64 Windows build and packaging

- Target `x86_64-pc-windows-msvc`; static CRT (`+crt-static`).
- Release profile: `opt-level = 3`, fat LTO, `codegen-units = 1`, stripped symbols.
- Do not ship with `target-cpu=native`. If profiling shows a hot loop benefits, add runtime AVX2 dispatch using `is_x86_feature_detected!`.
- Renderer: wgpu (DX12/Vulkan) with an OpenGL fallback; test on older GPUs and over remote desktop, since workshop machines are often modest.
- Per-monitor high-DPI manifest; user data in `%APPDATA%` via the `directories` crate; optional portable mode.
- Installers: MSI (`cargo-wix` or `cargo-packager`) plus a portable zip; `.gcproj` file association.
- Code signing for the executable and installer.
- Update check against a version endpoint (v2.0), with the user in control of installation.
- Secondary targets: macOS (x86_64 and aarch64) and Linux x86_64, built in CI once Windows is stable.

## 11. Testing and benchmarking

- **Property tests:** random instances must produce solutions with no overlaps, all parts inside sheets, correct quantities, valid guillotine trees and respected constraints.
- **Golden tests:** fixed instances with expected sheet counts for each strategy, to catch regressions.
- **Benchmarks:** `criterion` for speed; compare waste and sheet counts against PackingSolver and the `bin-packing` crate on identical instances. Add an importer for the ROADEF 2018 instance format.
- **Scale tests:** 1,000 and 10,000 part jobs, UI responsiveness during optimization.
- **File format tests:** load every historical project version.
- **Manual shop trials:** run real jobs and compare against the current process before release.

## 12. Development phases

Durations are indicative for one developer working part-time on the app; adjust after Phase 1.

1. **Foundation (2–3 weeks):** workspace, integer geometry, model, cut tree, shelf and guillotine heuristics, validator, property tests, CLI.
2. **Core UI (3 weeks):** egui shell, parts table, canvas with zoom and pan, worker thread, rotation, multiple stock sizes, undo/redo, save and load.
3. **Glass rules (2 weeks):** trim, kerf, break distance, minimum strip, offcut thresholds, remnant stock, defects, pattern merging.
4. **Shop output (3 weeks):** cut sequence sheets, labels, PDF reports, CSV/SVG/PNG export, Excel/CSV import, material library, commit-job, cost report.
5. **Advanced optimizer (3–4 weeks):** multi-start search, objectives, anytime tree search, scenario comparison, benchmarks against PackingSolver.
6. **Packaging v1 (1–2 weeks):** installer, signing, crash reporting, shop trials. Ship v1.0 here or after Phase 4 if the shop needs it sooner.
7. **CNC (4+ weeks):** DXF, shapes, offsetting, toolpaths, post-processor, Low-E, simulation. Needs the target machine decided first.
8. **Polish:** localization, accessibility, auto-update, documentation.

## 13. Out of scope for v1.0

- Non-guillotine and irregular-shape nesting.
- Cloud sync and user accounts.
- Direct machine communication (file export only at first).
- Mobile or web versions.

## 14. Risks and mitigations

| Risk                                                                        | Mitigation                                                                                                         |
| --------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------ |
| Heuristic layouts are not optimal                                           | Keep the validator and benchmarks; add tree search; offer scenario comparison; state "good, not provably optimal". |
| Real glass rules differ from assumptions (break distance, Low-E, edge work) | Validate rules with shop staff early; keep constraints configurable per machine profile.                           |
| Large jobs slow the UI                                                      | Worker thread, time budget, streaming results, cancel.                                                             |
| egui lacks some desktop widgets                                             | Use `egui_dock` and `egui_extras`; keep logic out of the UI so the framework can be swapped.                       |
| Old workshop GPUs or remote sessions                                        | OpenGL fallback and early testing on weak hardware.                                                                |
| File format drift                                                           | Versioned formats and migration tests.                                                                             |
| CNC tier is large and machine-specific                                      | Defer until a target machine is chosen; isolate in `gc-toolpath` and `gc-post`.                                    |
| Third-party crate quality or licensing                                      | Verify before adoption; wrap behind internal traits.                                                               |

## 15. Success criteria

**v1.0**

- Enter multiple stock sizes and parts with quantities and rotation settings
- Optimization runs off the UI thread with progress and cancel
- Every solution passes the independent validator
- Canvas shows layouts with parts, offcuts, waste, trims and cut numbers
- Results show sheets, waste %, offcuts, cut count and cost
- Cut sequence sheet and PDF report print correctly
- Save, load, autosave and undo/redo work
- CSV cut list exports
- Windows x64 installer runs on a clean machine

**v1.5**

- Material library, remnant inventory and commit-job work end to end
- Labels print with scannable codes
- Excel/CSV import with column mapping
- Waste within an agreed margin of PackingSolver on benchmark instances

**v2.0**

- DXF import and export
- G-code produced for the chosen machine and verified in simulation
- Auto-update and signed releases


- Results panel (sheets needed, waste %, offcut area)
- Layout canvas with part boxes, waste, offcuts
- Sheet selector for multi-sheet jobs
- Zoom/pan on canvas

### Phase 4 — Import/Export & Polish (Week 4)

- Save/load project files
- CSV cut list export
- SVG/PNG layout export
- Settings persistence
- Recent projects menu
- Error handling and edge cases

### Phase 5 — Packaging (Week 5)

- Release builds for Windows/macOS/Linux
- Installer or portable zip
- Code signing (Windows)

---

## 11. Out of Scope (v1.0)

- Nesting (non-guillotine, irregular shapes) — guillotine cuts only
- Cloud sync / user accounts
- Material inventory tracking
- Cost/pricing calculator
- DXF/CNC output
- Multi-material jobs in one project
- Rotation of parts (90°) — optional future feature

---

## 12. Risks & Mitigations

| Risk                                            | Mitigation                                                        |
| ----------------------------------------------- | ----------------------------------------------------------------- |
| Packing algorithm not optimal (shelf is greedy) | Document as "shelf packing", note that optimal nesting is NP-hard |
| Large part counts cause slow UI                 | Debounce auto-calculate, add progress indicator                   |
| egui canvas scaling issues                      | Use egui's built-in transform, test at multiple DPIs              |
| File format compatibility across versions       | Version the project format, handle migration                      |

---

## 13. Success Criteria (MVP)

- [ ] User can input stock sheet dimensions
- [ ] User can add multiple parts with quantities
- [ ] App calculates optimal shelf-packed layout
- [ ] App displays sheets needed, waste %, offcut area
- [ ] App visualizes per-sheet layout with colored parts
- [ ] User can save and load projects
- [ ] User can export cut list as CSV
- [ ] App runs on Windows desktop

---

*Plan complete. Ready for implementation upon user approval.*
