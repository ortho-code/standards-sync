# Composing several rule sets is silent about overlapping blocks

`SyncConfig::withRuleSet()` is additive and every set's rules fold together by resolved path, which is what lets a consumer declare a tier and a forge-specific companion side by side — the composition is documented in the [authoring guide](../authoring-org-packages.md#several-standards-in-one-consumer).
What it does not do is notice when two *separately declared* standards declare a same-label block: the later one replaces the earlier, and the earlier declaration's content is gone with nothing reported.
Within one standard that is the documented override mechanism and one author sees both declarations; across two, neither author can see the other, which turns an override into action at a distance.
Composer scripts left this entry on 2026-09-29: their declarations merge, so a standard declared beside another adds to what that one declares instead of replacing it.

Direction: report cross-rule-set overlap in the plan the way drift is reported, which needs no semantic change and makes the accident visible.

Trigger: the first pair of separately declared standards found to declare one label.
