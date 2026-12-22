# Catalog generation for org packages

`RuleCatalog`'s project shape becomes a parameter so an org can generate docs for its own rules; the same work makes the catalog's refusal guards testable.

Parked 2026-08-25: `RuleCatalog::fromProject()` hardcodes the engine's project shape (rule-library directory and namespace, scenario-suite directory and prefix).
That keeps an org package from generating a catalog for its own custom rules, and it keeps the catalog's three refusal guards (missing scenario coverage, a shared scenario directory, a foreign rule in a rule's fixtures) untestable — they fire only on a broken project, and the engine's is never broken.
The discovery classes' refusals are pinned directly, since `fromDirectory(directory, prefix)` already takes the shape as parameters; the catalog's fix is the same move — the project shape becomes a parameter (engine values as the default), after which deliberately broken fixture projects can pin the guards.
The same work is the moment to split `fromProject()`'s two coupled phases (rule pages first, then compositions over the claims that pass made).

Trigger: an org package wanting generated docs, or the next change to the guards.
