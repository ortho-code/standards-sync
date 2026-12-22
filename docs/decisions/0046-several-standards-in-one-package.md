# Several standards in one package are documented as a feature

- **Date:** 2026-08-29
- **Area:** [authoring-org-packages.md](../authoring-org-packages.md)

## Decision

Document it now as a capability rather than waiting for a second tier to exist somewhere.
The guide states the mechanics only — one templates directory, subdirectories as ordinary relative paths, the pass-down and what omitting it does — while how to divide that directory is authoring style and belongs in an org package's own docs, per [the genre split](0045-current-state-pages-and-a-dated-trail.md).

## Why

`include()` composing tiers was documented and scenario-covered from the start, but only across packages: the existing family scenario composes two anonymous `ComposableRuleSet`s with hardcoded paths, which never touches the `Authoring` layer where package resolution lives.
The same-package case — two `Standard` subclasses side by side, one handing its `Package` down — was therefore an expectation, not a proven behaviour, and the [authoring guide](../authoring-org-packages.md) carried it as a single subordinate clause.

**Proven** by two integration tests over the `Authoring` layer: with the package handed down, both tiers render `vendor/…` references for the one `templates/` directory; without it, the included tier self-locates and renders bare paths beside the including tier's `vendor/…` ones.
The second is the trap worth a test rather than a sentence, because in a consumer install both spellings resolve to the same package and the omission is invisible until a test injects a `Package`.

The mechanism is the engine's, it is now proven, and holding the documentation until an organisation happens to build a second tier would leave every other org to rediscover the pass-down by hitting the trap.
