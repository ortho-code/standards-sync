# A list nothing contributes to any more is reported once

- **Date:** 2026-09-28
- **Area:** [design.md](../design.md), the lock; [roadmap 0008](../roadmap/0008-removing-a-whole-list-or-what-a-dropped-rule-wrote.md)

## Decision

A list the lock recorded that no rule contributes to any more — a script the standards stopped declaring altogether — cannot be retracted: retraction happens inside a rule, and no rule is left that knows how to edit that list.
So whatever is left of it in the file is the project's own, and the report says so as the third note kind: ` NOTE composer.json › scripts.app-phpcs is no longer declared by any standard; it stays as the project's own.`
The note derives from the two locks — the lists the one on disk records and the one this sync writes does not (`SyncLock::forgottenBy()`) — so it shows during the `--check` before the sync and the sync itself, and never after, because the written lock no longer records the list.
A file that is absent keeps its lists in the lock, so a manifest missing for one run is never reported as forgotten.
Removing the list itself stays deferred on the roadmap.

## Turned down

- The lock's own diff as the only trace: it shows that the record changed, not that a script was left behind for the project to delete.

## Built

2026-09-29: `ForgottenList`, `Plan::forgottenLists()` and the report's third note kind.
