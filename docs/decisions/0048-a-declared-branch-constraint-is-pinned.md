# A declared branch constraint is pinned instead of refused

- **Date:** 2026-08-29
- **Area:** [rules/](../rules/README.md), the composer family

## Decision

Partly replaces [0034](0034-the-composer-json-family.md), whose branch decision closes with "an org constraint that itself names only a branch is an authoring error and is refused at rule construction".
That refusal is removed.

**What it does instead: it pins.** A declared constraint with no lowest version is written outright, exactly as `ComposerConfigSetting` does for a config value.
The reasoning is that decision's, unchanged and now applied a second time: where there is no ordering to floor, the declared value is enforced, because what a project may legitimately choose does not belong in the standard at all.
It is also what the rule already did from the other side — a project's `dev-main` is rewritten when the standard declares `^2.5` — so tolerating a project's `dev-master` against a declared `dev-latest` would have been the asymmetry.
The distinction is not cosmetic for the motivating case: `dev-latest` is the alias that resolves without loosening `minimum-stability`, `dev-master` is the branch, and a standard that names one while accepting the other says nothing useful.

Everything else the rule does — the wrong-section move, the both-sections duplicate, the abstention without a manifest — is unchanged, and the move now carries the pinned constraint rather than the project's.
`description()` and `explain()` say which of the two a declaration is, so neither the catalog nor a drift line leaves it implicit.

**The mode is derived, not declared.** `VersionConstraint::lowestVersion()` already answers "is there a floor here", so the rule reads the answer off the constraint rather than taking a parameter that could contradict it.

**Accepted cost.** An author who means a floor and writes a branch now gets a pin silently where they used to get a loud refusal.
That is the author's error to make, and the rule's own description states what it will do.

**The third mode, designed and not built: a null constraint meaning presence.** Requiring a package while stating no version at all is coherent and would slot in beside the two — but nothing needs it, and it has one unsolved detail: an absent package must be written with *some* constraint, and if the standard declines to name one the engine has to invent it, realistically `*`, which allows any major and cannot resolve a branch-only package under stable minimum-stability anyway.
Making the parameter nullable later is additive rather than breaking, so contract-first does not force the decision now.
Trigger: a standard that must require a package without stating any version.

## Why

A package publishing nothing but branches could not be declared by a standard at all — `roave/security-advisories` is the real case, and it publishes only `dev-master` and `dev-latest`.
The refusal existed because such a requirement could enforce no minimum and would therefore sit in a standard doing nothing silently.

## Turned down

- A sibling rule: one artifact (a requirement entry) split across two classes, with the section, duplicate and move logic duplicated or extracted for no other reason.
- An explicit enum beside the constraint (`MinimumVersion` / `PresenceOnly`), built first, then dropped.
  It represents states the constraint already excludes, admits the contradictory pair (a numeric constraint declared as presence), and adds a parameter for a distinction the value carries by itself.
- First: leaving a project's own branch alone — presence rather than a pin.
  Considered and built before the pin, and wrong for the reasons above: it contradicts the config-setting doctrine and the rule's own treatment of a project-side branch.

## Built

**Fixtures added**, per the behaviour-catalog rule: a pinned branch adds the package it pins; a project on another branch is rewritten to it; a pinned requirement moves into the section that covers the need; and it drops the redundant duplicate the same way a floor requirement does.
The unit cases that pinned the construction refusal are replaced by the pinned description, the byte-identical apply, and the rewrite explanation.
