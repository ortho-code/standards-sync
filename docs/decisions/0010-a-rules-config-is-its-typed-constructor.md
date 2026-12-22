# A rule's config is its typed constructor

- **Date:** 2026-07-15 (R0, open choice 3)
- **Area:** [conventions.md](../conventions.md)

## Decision

Typed constructor parameters (`new PhpStanMinLevel(minLevel: 6)`).
Adopt a `ConfigurableRule` seam or self-describing schema only if a rule's config gets rich.

## Why

The rule *is* immutable config + behaviour, which satisfies the prior-art "typed / validated" lesson without a separate seam.
