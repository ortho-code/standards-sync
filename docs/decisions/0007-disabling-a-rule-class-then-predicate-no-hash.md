# Disabling a rule: the class, then a predicate; no hash

- **Date:** 2026-07-15 (R0); overriding added 2026-07-17
- **Area:** [design.md](../design.md), composition; [roadmap 0010](../roadmap/0010-disabling-a-rule.md)

## Decision

Consumer-side disabling is not built yet; the mechanism is decided now so the contract needs no retrofit.
The ladder:

1. `withoutRule(PhpStanMinLevel::class)` — an FQCN list, the common case: "don't enforce this kind of rule".
2. Class + target path, if instances on different files ever need distinguishing (also the report's identity format).
3. A predicate, for full precision — config is PHP: `withoutRules(fn (Rule $rule): bool => ...)`.
   It can match on config through the rule's getters, which makes config-sensitivity visible and chosen.

Overriding follows the same seam (recorded 2026-07-17): config is code, so replacing an org rule's config — a custom target location, different import — is `withoutRule(X::class)` + `addRule(new X(...))`; rules stay immutable, nothing mutates an org-owned instance.
A rule whose target genuinely varies per project may additionally expose an optional constructor override defaulting to the tool's shared target — build that the first time a real project needs it.

## Turned down

- Matching by a hash of the rule's data (value equality), even as internal machinery behind a readable `withoutRule(class, config)` call.
  Rules are immutable value objects, so value equality is conceptually sound — but it rots at the wrong moment.
  A consumer disables a rule because they cannot meet the org minimum yet; that intent is class-level.
  When the org package raises the minimum from 6 to 7, a value-based match silently stops matching and the rule re-enables itself exactly when the standard got harder — nobody decided that.
  It also needs a canonical serialization of rule state (reflection over private properties, or an `equals()`/`fingerprint()` on the contract) for a case the predicate covers with zero machinery.
  Deduplication needs no equality either: folding an identical rule twice is a no-op because apply is idempotent.
