# Org-tier layering of tool imports is additive

- **Date:** 2026-08-02
- **Partly replaced** by [0022](0022-the-org-package-locates-itself-at-config-build-time.md) on 2026-08-02: the sync-time layer does not serve a parent-set path inside a set file, so the nested shape no longer waits for it.
- **Area:** [authoring-org-packages.md](../authoring-org-packages.md), composing tiers

## Decision

How a second-tier org package (one that `include()`s a base package) layers its own tool set on the parent's.
Decided for ECS and generalizing to every import rule; pinned by the `Ecs/Family` scenario.

**Each tier registers its own set; the consumer config carries both entries.**
Emergent from existing mechanics, no engine change: the include declares the base tier's rules first, the fold lets the base rule create (or find) the config and the second tier's rule inserts its entry after the base's.
The tools' own semantics then deliver the hierarchy: sets register in array order and later registration wins per-checker conflicts, so the second tier overrides the base exactly as declaration order intends.

Trigger to revisit: an org that wants consumers to see a single entry / not know the tier structure, or a tier that must *replace* (not extend) the parent's set.

## Turned down

- **For now, the nested shape**: the second tier's set file imports the parent set *inside itself*, and the consumer registers only the second tier's entry.
  Cleaner-looking consumer config, but it needs two things that don't exist yet, recorded here for when an org genuinely wants to hide its tier structure from consumers:
  1. Suppressing the base tier's import rule from within the second-tier package — that is the `withoutRule()` disable ladder of [0007](0007-disabling-a-rule-class-then-predicate-no-hash.md), decided at R0 but never built.
     Note the recorded per-class semantics: disabling by class would remove the second tier's own instance too, so this case likely forces the per-instance identity (class + config) the R0 entry deferred.
  2. A robust parent-set path *inside* the set file: a cwd-relative path (`vendor/<parent>/config/ecs.php`) only resolves while the tool runs from the project root, and a vendor-sibling `__DIR__` walk (`__DIR__ . '/../../<parent>/config/ecs.php'`) breaks under symlinked path-repo installs, where `__DIR__` resolves outside the consumer entirely.
     The install-location resolution layer ([0021](0021-install-location-a-root-aware-layer.md)) is the proper mechanism; nesting should wait for it.
