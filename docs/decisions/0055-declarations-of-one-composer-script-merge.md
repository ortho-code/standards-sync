# Declarations of one composer script merge

- **Date:** 2026-09-29
- **Partly replaced** by [0056](0056-the-projects-commands-stay-and-retired-ones-are-retracted.md) on 2026-09-29: a project's own commands stay, so the merged list is no longer exactly what the script runs.
- **Area:** [rules/](../rules/README.md), the composer family

## Decision

The closing sentence of [0034](0034-the-composer-json-family.md)'s script decision, reserving union semantics for "a later named constructor on the same rule", is superseded.
The ownership itself stands for now: the declared commands, merged, are exactly what the script runs.

**What it does instead.** Declarations of one script merge before the fold, through the engine's `ContributesToList` seam ([0049](0049-list-contributions-merge-before-the-fold.md)): in declaration order, each adding its commands after the earlier ones', a command declared twice counting once.
The merged list is still exactly what the script runs, so a command a project added is still removed; keeping those needs the engine to remember what the standards declared, which is a later step.
**A same-name declaration therefore adds rather than replaces**, which retires the override the authoring guide documented for scripts.
No known standard relied on it.

**One form, no named constructor.** A `createExtension()` beside the owning constructor was in the design and dropped before the build, because the split decided only two merge details.
The owner's commands going first is what declaration order already does — the engine's general rule, and for the import-tier rules also the tool's own precedence.
A later owning declaration replacing an earlier one had no user; what it would serve, a child standard dropping a parent's step, is enforce-absence and is on the [roadmap](../roadmap/0015-an-entry-that-must-be-absent.md) with its trigger.

**Verified 2026-09-28 (composer 2.10.2):** a reference to a script that does not exist is not an error.
`"app-checks": ["@app-a", "@app-nope"]` runs `app-a`, prints `You made a reference to a non-existent script @app-nope` and exits 0, and an empty list behaves as a missing script.
So an aggregate calling a script nobody declares any more skips that check silently rather than failing.

## Why

A framework standard declared beside a tier needs one more step in the aggregate the tier declares.
With one declaration owning the script, it could only restate the tier's whole list, which differs per tier, so the framework standard would have had to exist once per tier; and whichever rule set came later replaced the other's list with nothing reported.

## Turned down

In the order they were weighed:
- An order-dependent append rule beside the owning one — prototyped 2026-09-28 against the engine: declared after the tier it worked, declared before it the step vanished with `--check` green, and any unrelated drift in the manifest reported both rules as drifting although neither changed the outcome.
- A slot script the tier references and the framework owns — it rests on the composer leniency above, so every consumer without the framework standard would print the missing-script line on every run, and a mistyped reference would skip a check the same way.

## Built

**Fixtures**: one script scenario (a second declaration adds its commands after the first's, a shared one counting once) and two engine-level scenarios under `tests/Scenario/Engine/ListContributions/` (the order of two rule sets decides where each standard's commands go); no existing fixture changed.
