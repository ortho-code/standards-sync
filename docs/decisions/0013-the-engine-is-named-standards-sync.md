# The engine is named `standards-sync`

- **Date:** 2026-07-15; the vendor decided and revised 2026-08-25
- **Area:** [distribution.md](../distribution.md)

## Decision

- **The engine is named `standards-sync`.** The name describes the mechanism (it syncs standards), not the domain.
- **Org packages are named freely — nothing is enforced or checked.** The convention we recommend is the descriptive `<org>/coding-standards`, because that package literally *is* the org's coding standards.
  The engine is the tool; the org package is the standard.
  Consumers require the org package and rarely type the engine's name.
- **The engine gets a fresh public repository** with no history carried over: the old history is saturated with the previous owner's identity (names, namespaces, internal pipeline configs) beyond what a rename can scrub, and `docs/` + [prior-approaches.md](../history/prior-approaches.md) exist precisely so the design record survives without the commits.
  The old repos stay private as reference.
  Initial GitHub home: the maintainer's personal namespace; repo transfers redirect permanently, so the home can move later without breakage.
- **Decided 2026-08-25 — the composer vendor: `standards-sync/standards-sync`.** Both candidate vendors were verified free on Packagist before choosing.
  The project-named vendor follows the tool's peers (`rector/rector`, `phpstan/phpstan`, `deptrac/deptrac`), stays decoupled from any personal brand, and matches the bin name and the consumer config filename (`standards-sync.php`), which both predate it.
  The PHP namespace follows: `StandardsSync\` (tests under `Tests\StandardsSync\`).
  The GitHub home follows too: a `standards-sync` org (name verified free) receives the repository by transfer, the old URL redirecting permanently.
- **Revised the same date — the vendor follows the maintainer's umbrella organisation: `ortho-code/standards-sync`.** OrthoCode was adopted as the organisation for all the maintainer's projects, so the vendor and the GitHub home move under it (`ortho-code` verified free on Packagist and GitHub; the bare `orthocode` GitHub name is taken, and unrelated products share the word — an orthopedic-coding app, a keyboard kit — accepted as far outside this domain).
  The namespace takes the full vendor prefix — `OrthoCode\StandardsSync\`, tests under `Tests\OrthoCode\StandardsSync\` — trading the single-segment root for one identity across the organisation's packages (the `symfony/console` shape rather than `phpunit/phpunit`).
  The tool keeps its own name in the bin and the consumer config filename.
  The `standards-sync` vendor claim above was never published and the GitHub org is renamed in place, so nothing external breaks.

## Turned down

- "Coding standards" as an engine name: on Packagist that phrase is colonized by phpcs/ecs style rulesets (`doctrine/coding-standard`, `slevomat/coding-standard`, …), so it miscategorizes the tool — and the domain name rightfully belongs to the org packages.
- The maintainer's personal vendor: zero rename cost (everything was wired to it), but it frames an org-adoption tool as a personal project, and Packagist's no-redirect rule would have made that permanent.
