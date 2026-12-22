# Contributions merge per resolved file

- **Date:** 2026-09-29
- **Area:** [architecture.md](../architecture.md), the fold

## Decision

Partly replaces [0049](0049-list-contributions-merge-before-the-fold.md).
The merge runs within each root, after resolution, over the rules folding into one file, keyed by list key — exactly the key the lock records under.
Two rule classes contributing to one list in one file would collide in the lock the same way, so that is refused at plan time, naming both classes; a rule's own `withMerged()` therefore only ever receives its own class.

## Why

The merge grouped contributions by class, declared target and list key before resolution, while the lock records per resolved file and list key.
The two keys disagree once a rule's declared target varies with its configuration: `RenovateExtendedPreset` orders its candidates by its `createAs:`, so two standards extending presets with different creation formats would not have merged, yet would have folded into one existing config — the second's lock record overwriting the first's, each then retracting the other's preset, the list changing on every sync.
It stayed latent while `ComposerScript`, whose target is fixed, was the only contribution; the import-tier rules becoming contributions made it real.

## Turned down

- Keying the lock by rule class as well: its rendered form is a compatibility surface since its first release, and the change would serve a case no rule has.

## Built

2026-09-29: the merge moved after resolution, keyed as the lock is, and a list receiving contributions from two rule classes is refused.
