# Install-location resolution: a root-aware layer, deferred

- **Date:** 2026-08-02
- **Replaced** by [0022](0022-the-org-package-locates-itself-at-config-build-time.md) on 2026-08-02: the layer was built as config-build-time self-location, without the per-root seam, which stays parked with its trigger recorded there.
- **Area:** [authoring-org-packages.md](../authoring-org-packages.md)

## Decision

The base-set params and the phpstan ruleset param declare consumer-root-relative paths that assume where the org package is installed (`vendor/<package>/…`).
Discussed to its end during the ECS build; the direction is decided, the build deliberately deferred until after the ECS family ships.

- The facts: composer installs a package only ever at `<vendor-dir>/<package-name>` — the vendor-dir is the sole variable — but the engine itself only requires the org package to be *autoloadable*, not vendor-installed: a psr-4-mapped in-repo package works today, so install locations are genuinely free.
  A single-layout org declares its true path, whatever that layout is; what a declared path cannot express is one org package serving several layouts at once.
- **The direction: a resolution layer.** The org package locates itself at config-build time — `__DIR__` in its own class resolves in every layout (vendor copy, symlink, in-repo psr-4), no composer metadata needed — and a plan-time seam relativizes per root: the org declares a root-parameterized rule *factory*, the engine evaluates it per root, and the factory returns an ordinary pure rule carrying the computed entry.
  The `Rule` contract stays untouched, and the mechanism covers neon includes exactly as well as PHP entries — one uniform answer for all tool families, correct at every sync in any layout.
- **Accepted trade-off, explicitly:** a recomputed entry can leave its stale predecessor behind (the format writers are add-if-absent, and a lingering dead path makes ECS and phpstan refuse to run).
  Accepted because a sync's diff is always reviewed manually before it lands, and the R4 state file can later clean stale entries up as a bonus — provenance is exactly what R4 adds.
- Until the layer lands, the params stay declared consumer-root-relative paths; a consumer with a deviating layout overrides via `withoutRule()` + `addRule()`.

## Turned down

- Splitting the param into package + in-package path: cosmetic — the vendor assumption moves into the rule instead of going away.
- Runtime constant references (the tools' own SetList pattern: the org ships a path-constants class, the rule writes the inline FQCN, PHP re-resolves it on every tool run): the written entry never goes stale and no engine machinery is needed — but it only exists for PHP-config tools (neon has no runtime to late-bind in), splitting the family mechanisms.
  Set aside in favour of the uniform layer; remains the fallback if the layer disappoints.
- `phpstan/extension-installer`: the neon ecosystem's own resolution (auto-include at composer dump time), composer-installed consumers only.
  Recorded as the tool-native alternative for phpstan.
