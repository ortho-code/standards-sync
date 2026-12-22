# A declared command may accept the project's arguments

- **Date:** 2026-09-29
- **Area:** [rules/](../rules/README.md), the composer family

## Decision

The roadmap entry "an owned composer script cannot be varied" is closed by the first of the routes it listed: prefix instead of equality, opt-in per declaration.

`new ComposerScript(name:, commands:, acceptsArguments: true)` lets each of the declaration's commands match when the actual command is the declared one or continues with a space and more arguments, so a project's `phpstan analyse --memory-limit=1G` counts as the declared command and keeps its flag, and the aggregate's `@` reference carries it into CI.
The space is mandatory, so `analyse` never matches `analyse-nothing`, and the tolerance is suffix-only: a wrapping prefix (`php -d memory_limit=1G vendor/bin/…`) still needs a script of the project's own.
The matching moved into a `ScriptCommand` value object, which also recognises a retired command with the project's arguments after it, the rule [0056](0056-the-projects-commands-stay-and-retired-ones-are-retracted.md) recorded.
Declarations of one script keep each command's own tolerance; a command declared twice keeps the first declaration's.
`description()` names the commands that accept arguments, so the catalog and every drift line say what is tolerated rather than leaving it silent.

## Why

**Why opt-in.** Tolerance cannot tell an environmental flag from a weakening one.
Verified 2026-09-28: `phpstan analyse --level=0` on the command line overrides a config at level 9 — a real error went from "Found 1 error" to "No errors" — so a tolerant analyser command would let a flag silently defeat `PhpStanMinLevel`.
The default therefore stays exact, and a standard turns tolerance on only where it has decided the arguments are the project's to add.

## Built

2026-09-29: `ComposerScript`'s `acceptsArguments:` over the new `ScriptCommand`.
**Fixtures**: a declaration accepting arguments keeps the project's arguments; the existing variant scenario is retitled for the strict default it demonstrates.
