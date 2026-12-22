# Disabling a rule: `withoutRule()`, decided and never built

The R0 contract settled how a consumer stops enforcing a rule: an FQCN list first (`withoutRule(PhpStanMinLevel::class)`), a predicate over the rule for full precision, and overriding as `withoutRule()` plus `addRule()`.
Nothing implements it: `ComposableRuleSet` has only `addRule()` and `include()`, and `SyncConfig` only `withRuleSet()`, so a consumer's only opt-out is not declaring the standard, and a second tier cannot suppress a base tier's rule.
Disabling stops enforcement and leaves the file as it is; for a list contribution the lock then stops recording that list, so the next sync reports it once as no longer declared and its entries stay as the project's.
Where it lives is open: on `ComposableRuleSet`, so a tier can use it inside `enforce()`; on `SyncConfig`, so a consumer can apply it across every declared standard; or both.

Trigger: the first consumer that needs to stop enforcing one rule; [per-instance identity](0011-per-instance-rule-identity.md) builds on it.
