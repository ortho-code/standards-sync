# The package archive leaves out what only this repository's own development reads

- **Date:** 2026-09-30
- **Area:** [distribution.md](../distribution.md)

## Decision

The installed copy carried `ecs.php`, `phpstan.neon`, `psalm.xml`, `rector.php`, `renovate.json5`, `standards-sync.php` and `standards-sync.lock` beside the code, because `.gitattributes` export-ignored only `tests/`, `docs/` and a few others.
Nothing read them in `vendor/` — the engine reads a lock only at a consumer's own root — so the fix waited for the standard this repository consumes to ship a managed `.gitattributes` block covering every one of them.
It did, in its 0.3.1: synced here, the block took over the seven lines it duplicated, and the three it does not cover — `/docs`, `/deptrac.yaml`, `/docker-compose.yml` — moved below it, where the standard tells a consumer to put its own.
The archive is now `bin/`, `src/`, the manifest, the licence, the readme and the changelog.

A finding made while that block was built, about templates named after files git reads by name, is in [history/distribution.md](../history/distribution.md).
