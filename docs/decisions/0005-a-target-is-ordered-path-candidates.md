# A target is ordered path candidates: `FileTarget`

- **Date:** 2026-07-15 (R0)
- **Partly replaced** by [0033](0033-the-dist-candidate-is-preferred.md) on 2026-08-05: several existing candidates now resolve by the dist policy; the lone-candidate and creation legs stand.
- **Area:** [design.md](../design.md), resolution

## Decision

```php
/**
 * The file a rule targets, as ordered path candidates (the tool's own precedence).
 * The engine resolves it to the first candidate that exists, or the first if none do.
 */
final readonly class FileTarget
{
    /** @param non-empty-list<Path> $candidates */
    private function __construct(private array $candidates)
    {
    }

    public static function fromString(string $path): self
    {
        return self::fromStrings($path);
    }

    public static function fromStrings(string ...$candidates): self
    {
        // Path::fromString each; require at least one; reject absolute paths.
    }

    /** @return non-empty-list<Path> */
    public function candidates(): array
    {
        return $this->candidates;
    }
}
```

- **`target()` is a declaration, not a location.** The rule cannot return a resolved `Path`: rules are pure (no filesystem access to check what exists), and one rule instance fans across every configured root, where different candidates may exist — so the resolved path is a property of (rule, root, disk state).
  It lives on the plan's `Change::path()`, as in the baseline; `apply()` never sees a path at all.
- Resolution happens at plan time (the engine owns the filesystem port): the first existing candidate wins; when none exist, the first candidate is the target — which only matters for rules that create, since abstaining rules return null anyway.
  Rules with different candidate lists that resolve to the same file fold together.
- `fromString()` is the one-element case of `fromStrings()`: one resolution code path, no special case.
- The factories accept strings and parse at the boundary (the codebase precedent: `Path::fromString`, `SyncConfig::withRoots`); the object stores and exposes `Path`.
  `FileTarget` adds an invariant `Path` alone does not carry: targets must be relative, because they fan across roots.
- Each tool's rule family encodes its candidate list once (a phpstan helper returning the list above in phpstan's own precedence order) — an R3 detail, recorded so nobody re-derives per-tool precedence per rule.

What the candidates may be, name variants rather than format alternatives, is [0015](0015-one-rule-per-format-through-a-family-factory.md).

## Why

Real repos vary their config filenames (`phpstan.neon` vs `phpstan.dist.neon` vs `phpstan.neon.dist`), and the first intended consumer uses a `.dist` variant.
So this went into the contract now rather than being deferred: changing the base interface later breaks every rule ever written, and today zero rules exist.
