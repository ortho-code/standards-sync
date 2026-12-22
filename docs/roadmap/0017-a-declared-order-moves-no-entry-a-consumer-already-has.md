# A declared order moves no entry a consumer already has

`ComposerScript` enforces that each declared command is present and places only a missing one, so a standard that reorders its declaration changes the scripts it creates and leaves every existing one as it is.
Order is not part of what the rule checks either, so a consumer that moves a declared command later in its script still passes `sync --check`.
Met on 2026-10-05: an org standard moved `@standards-check` from the end of an aggregate `check` script to its front, so a drifted standard fails before the slow tools run, and its 8 consumers kept the old order until the entry was removed from each by hand and synced again.

Direction, agreed 2026-11-04: an optional `order:` on `ComposerScript` taking a `CommandOrder`, defaulting to `CommandOrder::Any`, today's behaviour, so adding it is non-breaking.
`CommandOrder::Declared` requires the declared commands to stand in their declared relative order, while the project's own commands may stand between them and never move: the longest run of declared commands already in order stays, every other declared command is taken out of where it stands and placed again as a missing one by the rule's existing placement, and `explain()` names the moved ones as drift.
`CommandOrder::Grouped` adds that the declared commands stand together: a project command between them moves to directly after the group, and moving it to the front is left to the project.
With `[@standards-check, ecs, phpunit]` declared and `[ecs, @psalm, phpunit, @standards-check, @own]` in the project, `Any` leaves the script as it is, `Declared` writes `[@standards-check, ecs, @psalm, phpunit, @own]`, and `Grouped` writes `[@standards-check, ecs, phpunit, @psalm, @own]`.
Merged declarations already have an order, the order the standards are declared in, so several standards compose without a new rule.
The import-tier rules would face the same choice with more at stake, since their order is semantic: the later entry wins.

Trigger: a second standard that needs its declared order kept, or a consumer whose reordered script runs a slow tool before the check meant to run first.
