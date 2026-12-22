# An exclusive composer script

An optional `exclusive:` on `ComposerScript`, defaulting to `false`, so adding it is non-breaking.
Exclusive means the script runs exactly the commands its declarations list together and the project's own commands are removed — the behaviour before 2026-09-29, with other standards' contributions still merged in.
If any declaration of a script is exclusive, the merged script is; it combines with `acceptsArguments`, a declared command carrying the project's arguments still counting as declared, and it needs no lock, since anything undeclared is removed anyway.
It combines with [`order:`](0017-a-declared-order-moves-no-entry-a-consumer-already-has.md) as well: `CommandOrder::Declared` puts the remaining commands in declared order, and `CommandOrder::Grouped` adds nothing, since no project command is left to stand between them.
Named `strict:` until 2026-11-04, when the ordering options needed names beside it and "strict" said too little about which of the two it meant.

Trigger: a standard needing a script guaranteed to run nothing it did not declare, such as a release or deploy entry point.
