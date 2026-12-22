# Per-instance rule identity

Identity as class plus target path.

The shape to weigh when it arrives: identity as (class, resolved target) reads naturally for the file-targeting rules but does not separate two `ComposerScript`s, which share a target and differ by name — so either identity comes from the rule itself (a method on the contract, which every rule must then implement) or from the declaration site (an optional label passed at construction, which costs nothing for rules that never need it).
The second keeps the contract untouched and is the cheaper first cut.

It came close on 2026-08-28 and then dissolved, which is worth recording: composer puts a *dependency's* binaries on the script PATH and never the root package's own, so this repository — which ships the tool — could not run a standard's `standards-sync sync --check` script by its bare name, and disabling only that one script would have needed identity per instance.
The fix was not disabling anything: a `post-install-cmd` links the package's own binary into the bin directory, so a package that ships a tool can consume its own standard unchanged.
The same coarseness still applies to `ManagedBlock`, where one identity covers every block a standard ships (see the [block extension-point entry](0006-a-managed-block-has-no-extension-point.md)).

Trigger: a real case where disabling by class is too coarse.
