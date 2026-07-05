# JLM theme — plan

A child OJS 3.x theme for the Journal of Language Modelling. Maintenance mode:
it works, it runs a live journal, and the goal is to keep it clean and buildable
rather than to grow it. This plan lists only work that is real and proportional.

## Done

See `CHANGELOG.md`. In short: git restored, CI rewritten to validate LESS with
pinned actions, LESS confirmed to compile, README rewritten, icon added.

## Open (low priority)

- **OJS version check.** Confirm the theme still renders correctly against a
  current OJS 3.3+/3.4 release and note the tested versions in the README.
- **Font sweep.** `fonts/index.less` loads every JLM weight. If a live journal
  only uses a subset, drop the unused `@font-face` blocks to cut page weight.
- **`font-display: swap`.** Add to the `@font-face` rules so text paints before
  the web fonts finish loading. One-line-per-face change, measurable win.
- **Plugin cleanup.** `JLMThemePlugin.inc.php` has a block of repeated
  `removeStyle('fontNotoSerif')` calls (copy-paste noise) and commented-out
  dead lines. Trim when next touched.

## Non-goals

No package.json build system, no Docker, no visual-regression harness, no
theme-customizer UI. OJS compiles the LESS itself; a second toolchain would be
weight without payoff for a single-journal theme.
