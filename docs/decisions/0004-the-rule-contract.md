# The `Rule` contract

- **Date:** 2026-07-15 (R0)
- **Area:** [design.md](../design.md), the `Rule` contract; [architecture.md](../architecture.md), the pipeline

## Decision

Designed on paper against the three probes; R1 builds it.
The pre-R0 decisions ([0001](0001-drift-derives-from-a-pure-apply.md), [0002](0002-a-rules-identity-is-its-class-name.md), [0003](0003-whole-file-removal-is-deferred.md)) stand; where a detail is superseded, its record says so.

```php
interface Rule
{
    /** The file this rule transforms, as ordered path candidates. */
    public function target(): FileTarget;

    /**
     * Pure, idempotent transform from current content to desired content.
     * Null in: the file does not exist. Null out: the file should not exist.
     */
    public function apply(?string $content): ?string;

    /** One line stating what this rule enforces; feeds the drift report and the generated docs. */
    public function description(): string;
}

/** Opt-in seam for rules whose drift is not self-evident from the diff. */
interface ExplainsDrift
{
    /** Why the content drifts, e.g. "level 4 is below the minimum of 6". */
    public function explain(?string $content): string;
}
```

How the engine uses it:

- **The fold.** Group rules by resolved target, then fold each file's rules in declaration order over the current content; one `Change` per file, `Engine::apply` stays the only writer, `--check` stops before writing.
  Rules never touch the filesystem — the engine reads each file once and passes content in, which is what keeps a rule testable as a plain string-to-string function.
- **`ChangeKind` derives from the fold's endpoints**: null → string is Create, changed string → string is Update, unchanged is InSync.
  String → null is delete — refused at plan time with a clear error until a delete branch (`ChangeKind::Delete`, a delete-capable `Filesystem` port) exists.
- **Per-rule drift attribution is free.** The fold records each rule's before/after; rule *i* drifted exactly when it changed the running content.
  The report can name the drifting rules per file (short class name + target, `description()`, `explain()` where implemented) — as informative per rule as hand-written checks would have been, which closes the last gap of the derived-check decision.
  *(Refined 2026-07-16, first dogfood run: indistinguishable instances — same class, description and explanation, e.g. a same-label override where both rules drift — collapse into one report line with a count. Per-instance origin identity, i.e. which rule set contributed the rule, is deferred; candidate shape when a real need appears: a `--verbose` report naming the contributing rule set.)*
- **`target()` lives on the rule, not in external pairing.** How a rule answers it is its own business: file-specific rules hardcode it (an `.editorconfig` rule cannot be pointed at `phpstan.neon` by construction); only genuinely file-generic rules (`ManagedBlockRule`) take the path as constructor input.

## Turned down

- Config that pairs paths with rules externally: it allows exactly the mismatch `target()` on the rule makes inexpressible.

## Built

R1, 2026-07-16: the baseline refactored onto `Rule`, with the block work as `ManagedBlockRule` and the engine owning resolve-group-fold.
The scenario suite and the pipeline tests carried over.
`RuleSetInterface` became `RuleSet` (the other ports are suffix-less).
