# The ECS family

- **Date:** 2026-08-02 (R3, third tool)
- **Area:** [rules/](../rules/README.md), the ECS family

## Decision

The third tool family, chosen because `ecs.php` shares Rector's fluent-builder config style (same Symplify heritage) — the first real cross-family reuse test of `Formats/Php/FluentChainWriter`.
Designed against the verified config surface of ECS 13.2.17 (read from the installed source, not recall):

- Config discovery: `--config`/`-c`, else `ecs.php` in the working directory — a single candidate, no `.dist` variants (`EasyCodingStandardContainerFactory`), shared as `EcsConfigFile::target()`.
- The config file must return a callable receiving `ECSConfig`; `ECSConfig::configure()` returns `ECSConfigBuilder`, which implements `__invoke(ECSConfig)` — the documented canon, structurally identical to Rector's builder.
  The older closure form (`return static function (ECSConfig $ecsConfig): void {…}`) is **actively deprecated**: a closure root config prints a console warning and sleeps five seconds on every run, so the fluent-only scope needs less justification here than it did for Rector.
- `->withSets([...])` takes file-path strings — the native Tier A import, under the same method name as Rector's: each set file is `require`d, asserted callable, and invoked against the same `ECSConfig`; the official `SetList` constants are `__DIR__`-based path constants.
  The deprecation guard covers root configs only, so set files may stay closures (ECS's own sets are).
- An in-the-wild sharing variant to know about: a monorepo hosts a base-ruleset file that returns the *builder itself*, and each package's `ecs.php` does `$config = include '…/base-ruleset.php'; return $config->withPaths(…)->withSkip(…);` — a valid fluent chain that never contains the text `ECSConfig::configure()`.

The decisions:

- **Fluent-only scope, marker-guarded.** `EcsConfigFile::assertFluentChain()` requires the literal `ECSConfig::configure()`; anything else — the closure form, the include-chain variant above — is refused at plan time with a convert-to-fluent message (the Rector / inline-`includes:` precedent).
  The cost asymmetry decides it — a false refusal costs one manual conversion; a wrong edit is silent misconfiguration.
  Revisit against real include-chain repos when one adopts the engine.
  *(The trigger fired on 2026-08-11; what the measurement found, and the three shapes left open, are in [the ECS findings](../history/ecs-family.md).)*
- **`EcsBaseSet`** (param `set:`, the set file's consumer-root-relative path — the param revision of [0023](0023-the-set-param-is-a-path.md), applied to both rules) mirrors `RectorBaseSet`'s behaviour table: an absent file is created as the canonical fluent skeleton holding just the import, deliberately without `withPaths()` (the maintainer owns their parameters); a chain without `withSets` gains the call appended at the end; a block-form array gains the rendered entry (`__DIR__ . '/<path>'`), matched verbatim with no quote-stripping; an inline single-line array is refused with a convert-to-block-form message.
  Implements `ExplainsDrift`.
  Shared family knowledge lives in `EcsConfigFile` (target, fluent guard, created skeleton), mirroring `RectorConfigFile`.
  Side fact: create-on-absent also means a consumer never meets ECS's own interactive config generator (ECS offers to write an `ecs.php` when none exists).
- **`FluentChainWriter` is reused unchanged** — the cross-family reuse this phase was chosen to test holds at design level; no new `Formats/` code.
  Verified: the `->withSets(` call matcher cannot false-hit `->withPreparedSets(` or `->withPhpCsFixerSets(`.
- **Ship the base set only** — the Rector review's parking discipline applied a priori; the floor and pin surfaces are recorded here for when a real need appears:
  - Levels: four additive methods (`withSpacesLevel`, `withArrayLevel`, `withControlStructuresLevel`, `withDocblockLevel`), a natural int over a fixed per-category rule list; overshooting the list is **silently clamped** to its end (Rector warns instead).
    The extra hazard a future floor must handle: ECS itself refuses a level method combined with the equivalent prepared set (or `common`) with a `SuperfluousConfigurationException` — a blindly written floor can make the consumer's own ECS run throw.
  - Pin-relevant builder semantics: `withSets` merges across calls, while `withRules` and `withSkip` overwrite the builder's earlier state.
- **Per-tool classes stay** — the R2 doctrine's "never first" applies to its second member too: `EcsBaseSet` is written as its own small rule over the shared writer.
  Agreed rider: the build report breaks down what is byte-identical versus tool-shaped across `RectorBaseSet`/`EcsBaseSet`, so any extraction is proposed on evidence; the trigger remains a third fluent-builder tool.
- **Naming**: `Rules/Ecs/` with `EcsConfigFile` and `EcsBaseSet` — the tool prefix PascalCase-normalized per the `PhpStan` precedent (the tool spells itself "ECS"); the constructor param is `set:`, ECS's own `withSets` vocabulary.

## Turned down

- Guarding only the edit's mechanics (the file ends in a `;`-terminated chain), which would edit include-chain configs too.
  That is the same textual edit under a weaker precondition, editing blind on top of a base the rule cannot see: the appended org set would double-load a standard the include already carries, and the failure mode moves from a loud one-time refusal to a silently wrong config that syncs green.
- Config-flavoured rule names, reconsidered 2026-08-02: `EcsConfig` collides with the tool's own class — PHP resolves class names case-insensitively, so `EcsConfig` and `ECSConfig` are the same name to an importer — and `EcsConfigFile`-style names describe the edit target (and the existing support class) rather than the declared artifact; the artifact-noun convention stands.

## Built

2026-08-02, against ECS 13.2.17; `FluentChainWriter` was reused without any change, confirming the cross-family bet.
