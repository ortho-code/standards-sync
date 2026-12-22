# Rules that share a file but not its creation candidate create two files

Each rule resolves its own target, so where no candidate exists yet each takes its own first one.
Two `RenovateExtendedPreset`s declared with different `createAs:` in a repository without a renovate config therefore create both `renovate.json` and `renovate.json5`, and the next sync refuses, because both now exist for one target (verified 2026-09-29).
Renovate's is the only target that varies with a rule's configuration today, so only two standards that both extend a renovate preset can meet it.

Directions: resolve creation once for every rule whose candidates overlap, taking the first declaration's creation candidate; or refuse at plan time when overlapping targets would create different files.

Trigger: the first pair of standards declared together that both extend a renovate preset with different creation formats.
