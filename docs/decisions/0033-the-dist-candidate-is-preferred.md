# Resolution prefers the dist candidate; same-side ambiguity refuses

- **Date:** 2026-08-05
- **Partly replaced** by [0072](0072-the-php-cs-fixer-family.md) on 2026-12-23: the php-cs-fixer family lists its dist file first, so a config-less project gets the committed file rather than php-cs-fixer's local override; resolution with both files present is unchanged.
- **Area:** [design.md](../design.md), resolution; [rules/engine.md](../rules/engine.md)

## Decision

The design pass the 2026-08-04 flag on multi-file config resolution called for (the flag is in [the trail](../history/rule-model.md)); it partly replaces [0005](0005-a-target-is-ordered-path-candidates.md).
The finding that settled it: first-existing resolution does not just pick a debatable file — it makes the plan **machine-dependent**.
In a repo carrying a committed `phpstan.neon.dist` and a gitignored local `phpstan.neon`, a local sync writes the standard into the personal file (`git diff` shows nothing — the file is gitignored, and a floored local level is clobbered on the way), while CI `--check` still fails because the dist file never changed: local sync and CI check disagree about the same repo.
Affected wherever a target has dist candidates: phpstan and psalm (three candidates each), rector (`rector.php` / `rector.dist.php` — the flag did not name it, but its resolver is the same override pattern), the future php-cs-fixer and phpunit families, and any org-declared `ManagedBlock` target with a dist variant; ECS is untouched (single candidate).

- **The policy.** No candidate exists → create the first (unchanged).
  Exactly one exists → sync it, whatever its name (unchanged — the dominant single-`phpstan.neon` repo).
  One dist and one non-dist exist → **the dist variant is the sync target**: the dist naming convention has one universal meaning — the dist file is the committed home, and the non-dist name exists precisely so an uncommitted file can shadow it, which is the only reason a repo carries both.
  The standard lands in the committed file, the diff is reviewable, the local file stays the developer's business, and local sync agrees with CI byte-for-byte.
- **Same-side ambiguity refuses at plan time** — more than one existing dist variant (`phpstan.neon.dist` + `phpstan.dist.neon`) *or* more than one existing non-dist variant.
  Widened deliberately from the proposal's dist-only refusal, so both sides are covered: two files on the same side of the convention are a confused repo, not a workflow, and even where the dist preference could technically still resolve (several non-dist files beside one dist), the passed-over-file note below could not name a single shadowing file — fail-loud is the doctrine.
  Resolution therefore proceeds only with at most one existing file per side, leaving three live shapes: dist alone, non-dist alone, one of each (dist wins).
  Plain `RuntimeException` like the existing plan-time refusals; this does not unpark the refusal-exception decision in [conventions.md](../conventions.md).
- **Dist-ness derives from the name, not a declaration**: a candidate is a dist variant when its filename carries a dotted segment exactly `dist` (`phpstan.neon.dist`, `psalm.dist.xml`, `.php-cs-fixer.dist.php`, `phpunit.xml.dist`).
  Safe because the classification only takes effect when several candidates exist on disk, and it means org-declared `ManagedBlock` targets get the policy with zero new authoring API; the convention is already engine knowledge — `MarkerSyntax` detection walks extensions right to left precisely so the `dist` suffix does not hide the real type.
  This is not the R2 "registry rediscovers declared knowledge" smell: nothing is declared today, and the `.dist` segment is the pattern's defining artifact.
- **A passed-over non-dist file is reported, never silent**: the plan note reads along the lines of "phpstan.neon exists and replaces phpstan.neon.dist for tool runs; the standard was synced to the dist file".
  This is the honest answer to the flag's "locally overridable by construction" dimension — the sync cannot change the tool's own semantics (the local file is the escape hatch the tools designed), but it never lets the shadowing pass silently.
  The wording is deliberately pattern-agnostic, so the odd repo that *commits* both files sees the same true sentence every run.
  Mechanically the fact rides on `ResolvedTarget`; resolution already discovers it — the only added cost is scanning the full candidate list instead of stopping at the first hit.
- **Creation stays on the first candidate** (the non-dist name).
  A repo that wants the dist pattern renames once; a lone dist file resolves normally from then on.
- Genuine multi-file *merging* (docker-compose's `compose.override.yaml`) stays out of scope until such a tool family arrives, as flagged.
- **Build scope:** `Engine::resolveTarget()` gathers all existing candidates and picks per policy; the dist classification on `FileTarget` (or `Path`); `ResolvedTarget` carries the passed-over fact; the report renders the note.
  Scenario fixtures per the behaviour-catalog rule: dist + local resolving to the dist file (phpstan as the representative family — resolution is engine-level), both refusal cases, and the note; the multi-non-dist refusal is only expressible via a `ManagedBlock` target today, since no tool family declares two non-dist names.
  Slots anywhere relative to the composer.json family — nothing there waits on this (composer.json is single-candidate).

## Turned down

In the order considered:
- **Plan-time refusal whenever more than one candidate exists** — the interim the flag itself proposed.
  It fires only on developer machines (CI sees one file), so it blocks local sync for exactly the legitimate override workflow, the only fix its message could offer is deleting the developer's own file, and the machine-dependence survives as local-refuses-CI-passes.
  With the policy decidable now, shipping the stopgap first is work replaced immediately.
  The interim refusal was never built; the design pass went straight to the policy.
- **Sync every existing candidate** — enforces the standard on local runs too, but edits a gitignored personal file (invisible to any review — the reviewed-diff assumption the install-location decision leans on), reverts the developer's deliberate deviation, inserts a duplicate org include beside the local file's own dist include (transitive includes are invisible to the entry match), and grows one-target-many-changes machinery.
  The cost lands on exactly the legitimate pattern.
- **Asking git which file is tracked** — the actual definition of "committed home", but it needs a VCS port the pure-filesystem engine deliberately lacks, and the name convention gives the same answer without one.
  The residual this leaves, accepted: a repo whose *only* config is a gitignored local file is indistinguishable from a normal single-file repo, and sync writes there.
- **Sync the dist file + check-only on the local file** — would flag local drift without touching the personal file, but produces false drift by construction: a proper local override inherits everything through its dist include, which value-aware rules cannot see without cross-file include semantics — the universal-merge non-goal in miniature.
- Explicit per-candidate roles on `FileTarget` — every declaration site restating what the name already says.

## Built

2026-08-06: `Path::isDistVariant()` (a dotted segment exactly `dist` in the final path component — directories named `dist` do not count), the resolution partition in `Engine::resolveTarget()` with the two same-side refusals, and `ResolvedTarget`/`Change` carrying the shadowing file into the report.
*(Refined the same date, from review — the dist knowledge had smeared across general types: the classification moved off `Path` (a general filesystem value carries no config-naming convention) and the policy out of `Engine` into a dedicated `Core/Engine/TargetResolver` owning the whole convention — the `dist` segment constant, the partition, both refusals, the preference — with `Engine` back to collect–resolve–fold orchestration; `ResolvedTarget::shadowedBy()`/`Change::shadowedBy()` are documented as the general concept (an existing candidate the tool reads in preference to the resolved file), the dist story living only in the resolver and the report sentence; `DriftReport` renders notes through a general `notes()` seam whose single kind is the shadowing note — a plan-level note mechanism waits for a second kind per never-first, plausible trigger: the parked refusal-as-report-entry decision in [conventions.md](../conventions.md). Behaviour-preserving: byte-identical messages and output, zero fixture changes.)*
The note renders as a plain ` NOTE ` line beside the ` UPDATE ` file lines, not a SymfonyStyle note block — the block word-wraps at terminal width, making the sentence environment-dependent and untestable — and it renders on every run, in-sync targets included, per the decision's never-silent intent (CI never sees it: no local file exists there).
Two amendments to the build scope as recorded above: the refusal cases are pinned in the Engine integration test rather than scenario fixtures, following the delete-refusal precedent (a refusal has no before/after shape for the fixture catalog or the docs generated from it); and the resolution scenarios live in a new top-level scenario group, `tests/Scenario/Engine/` — engine-level pipeline behaviour is not a rule, so the rule-mirroring layout gained an engine group, recorded in [conventions.md](../conventions.md).
Its `TargetResolution/` fixtures: the local override left untouched beside the synced dist file, and a lone dist file syncing normally.
Verified live in a test consumer.
