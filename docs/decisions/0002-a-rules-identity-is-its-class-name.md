# A rule's identity is its class name

- **Date:** 2026-07-15
- **Area:** [design.md](../design.md), the `Rule` contract

## Decision

Config and disable lists use the FQCN (`PhpStanMinLevel::class`).
Human-facing output (drift report, generated docs) uses the short class name, plus the target path when one class has several instances: `PhpStanMinLevel (apps/api/phpstan.neon)`.

Trade-offs, accepted with their fixes:
- Renaming a rule class breaks consumers' disable lists → a rename is a major version bump; optionally keep a deprecated class alias for one release.
- One class instantiated several times (a key rule for two keys): disabling by class disables all instances → if a real per-instance case appears, add per-instance identity keyed on class + target path.
  Don't build it now.

## Why

Refactor-safe, IDE-autocompleted, and no parallel registry of string IDs to keep in sync.

## Turned down

- A string-ID registry: a second source of truth.
