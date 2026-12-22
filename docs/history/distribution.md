# Distribution: findings

What was found about distributing the engine and its standards that is not a decision; the naming and release decisions are records [0013](../decisions/0013-the-engine-is-named-standards-sync.md), [0043](../decisions/0043-v0-without-a-compatibility-promise.md) and [0060](../decisions/0060-the-package-archive-leaves-out-development-files.md), and the current policy is [distribution.md](../distribution.md).

## Found 2026-09-30 — a template named after a file git reads by name is live in an org package's own repository

Found while the standard's managed `.gitattributes` block was built ([0060](../decisions/0060-the-package-archive-leaves-out-development-files.md)): `templates/` is in the package's working tree, so a `.gitattributes` there applies to the templates beside it, and an export-ignore list under that name strips the very templates it lists from the package's archive.
Verified with `git archive`, and verified for `.gitignore` as well, whose lines keep a matching new template out of `git add -A`.
The guidance — save such a template without the dot, and the target keeps the real name — went to the [authoring guide](../authoring-org-packages.md).
