# Compatibility with output earlier versions already wrote

The invariant in [architecture.md](../architecture.md) states the property: recognition is matching against the *current* rendering, nothing records what was written before, and nothing retracts — so a rendering change appends a duplicate beside the stale original instead of updating it.
Every in-place rule that does not contribute to a list sits on this, not just managed blocks: the marker grammar and what the value rules write.
The 0.2.0 marker change is the worked example — a two-character edit that became a breaking release with a hand migration across 21 files.

Directions, in rising cost and coverage: match structurally rather than on the fully rendered line, so cosmetic changes stop being breaking; have matchers also recognise a recorded list of superseded forms and rewrite them on the next sync, which repairs what is already in the wild at the cost of carrying that list; or the state file below, which is the general answer and covers removal too.
Whichever is chosen belongs in the [v1 BC-surface audit](0001-the-bc-surface-audit.md).

The state-file direction exists since 2026-09-29 for rules contributing to a list — composer scripts and every import-tier rule, so an org package moves a template or renames a preset as an ordinary release ([the decision](../decisions/0053-import-tier-rules-contribute-and-a-replacement-takes-its-place.md)); marker decoration and the value rules stay on the coupling.

Trigger: the next change to any rendered output, or the first outside consumer — whichever comes first, because after either one a break stops being cheap.
