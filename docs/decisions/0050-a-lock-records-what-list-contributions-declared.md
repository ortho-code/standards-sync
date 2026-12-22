# A lock records what list contributions declared

- **Date:** 2026-09-28
- **Area:** [design.md](../design.md), the lock

## Decision

**The memory: `standards-sync.lock`**, one per root, committed beside `standards-sync.php`, rendered and owned entirely by the engine (`Core/Lock/SyncLock`).
It records, per file and list key, the entries the list contributions declared at the last sync — what the standards declared, never what the file holds.
`ContributesToList` gained `entries()` for it.
It is planned as one more file of its root, so `Engine::apply` stays the only writer and `--check` reports it like any other drift.
**A missing lock is drift**: a consumer upgrading to an engine that writes one fails `--check` once, until a sync writes it.
A root without list contributions gets no lock, and an absent file keeps whatever the lock recorded for it, since nothing was enforced there to supersede it — recording nothing instead would forget declarations that still stand.
A malformed lock, or one this engine did not render, is refused with the fix in the message: delete it and sync again.

**Its rendered form is a compatibility surface from its first release**: a `_readme`, as `composer.lock` carries one, stating what the file is for and not to edit it; the file map nested under `files`, so a later top-level key never shares a namespace with file paths; files and list keys sorted, so the rendering depends only on what was declared and never on declaration order; entries in declared order.
The `_readme` states the lock's purpose — letting the next sync retract what the standards stop declaring — from the first release, although the retraction lands as the next step.

The lock is the shape the prior-art study pointed at (`symfony.lock`, see [prior-art.md](../history/prior-art.md)), keyed per file and list rather than per package, because the merge has already combined the packages by the time anything is recorded.

**Known limit, accepted.** Once the project's entries are kept, an entry a project added that a standard later starts declaring becomes the standard's, and is retracted if the standard later retires it.

## Why

Keeping a project's own entries in a list means an entry the standards stop declaring is indistinguishable from one the project added, unless something remembers what the standards declared.
Managed blocks never needed that, because their markers carry their own provenance; a list inside JSON, neon or PHP has nowhere to put a marker.

## Turned down

- Tombstones declared by the standard (`retired: […]`): they need no new file, but the author must list every retirement and every superseded rendering, forever.
- No memory at all, with undeclared entries reported as a note on every run: cheapest, but a permanent note on every project's deliberate additions trains readers to ignore notes — the reasoning the abstention note was built on.
- A missing lock passing `--check`: a consumer that only ever runs the check would never get one, and retraction would silently never happen there.

## Built

2026-09-29: `standards-sync.lock` per root, planned as one more file, with `ContributesToList::entries()`; nothing was retracted through it yet.
The same date, retraction through the lock: `ContributesToList::withRetired()`, through which the engine hands each contribution the entries it declared at the last sync and declares no longer, and `ComposerScript` keeping the project's commands ([the composer-family entry](../history/composer-family.md#changed-2026-09-29--the-projects-commands-stay-and-commands-the-standards-stop-declaring-are-retracted)).
