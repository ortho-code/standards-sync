# The psalm family is next: the first XML tool, and the first with no import

- **Date:** 2026-08-02 (R3, fourth tool)
- **Area:** [rules/](../rules/README.md), the psalm family

## Decision

Chosen over deptrac the same date, deliberately for being the most different family on the board — each R3 phase is an abstraction stress test, and psalm stresses three new dimensions at once:

- **The first XML config** (`psalm.xml`).
  The 2026-07-16 block-format decision ([0015](0015-one-rule-per-format-through-a-family-factory.md)) already refused XML for the marker family (the grammar draws comment-lead lines; create-from-nothing yields a rootless fragment, append-at-end lands after the root close tag) and said structured rules are the right tool there — psalm is that case arriving.
  It forces the first `Formats/Xml` member: targeted attribute rewrites on the `<psalm …>` root and child-element insertion copying the file's indentation — still no parse-and-dump (the recorded anti-goal: reserialization destroys the consumer's formatting and comments), fail loud on anything unrecognizable.
- **The first family with no Tier A.** Psalm has no native "extends another psalm.xml", so nothing rides `composer update`: every shareable value is a synced value, and the standard propagates only on sync runs.
  This also breaks the phpstan floor discipline's shape — there is no imported ruleset to carry the level, so the guard's `OnMissing` choice needs fresh judgment (open design question, alongside what a created-on-absent config should hold, if creation is even wanted for a tool whose config is mostly per-repo).
- **An inverted level scale.** Psalm's `errorLevel` runs 1 = strictest to 8 = loosest (to be verified from the installed source at design time), so the org guard is numerically a *ceiling*: enforce `errorLevel ≤ N`, lower a looser value, never touch a stricter one.
  Confirms the R3 finding a third time: level value objects are tool-shaped; there is no generic level to extract.

Known and accepted going in: the June inventory rated psalm the weak candidate — "no native extends… you'd share ~20% of the file" (`errorLevel`, `<plugins>`, default `<issueHandlers>`; the bulk — `<projectFiles>`, `<ignoreFiles>`, `errorBaseline` — is per-repo).
The phase is chosen for abstraction coverage, not leverage; real demand exists regardless (every repo in the first consumer org owns a standalone `psalm.xml`).
Candidate first tranche, settled at design time: the error-level ceiling guard and a plugin enforce-presence rule; pinned root attributes if a real value asks for it.

Psalm is installed nowhere in this development setup, so the design phase opens by adding it to a test package and reading the verified config surface from the installed source (config discovery order and `.dist` variants, the level grammar, plugin registration, issue-handler shape) — never from recall.

The design is [0031](0031-psalm-two-rules-enforcement-without-abstention.md).
