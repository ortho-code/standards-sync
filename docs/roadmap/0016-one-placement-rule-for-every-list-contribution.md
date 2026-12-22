# One placement rule for every list contribution

Where a missing entry lands differs by rule today.
`ComposerScript` inserts it directly after the entry declared before it, the first one at the front of the script; the import-tier rules put it in the place of an entry they retire, and append it otherwise, so a standard's entry lands last where the tools let the later entry win.
The two agree on a replacement at the front of a list and disagree elsewhere: after a project's own command, `[own, old]` becomes `[new, own]` for a script and `[own, new]` for an import, and a newly declared second import lands after the project's entries rather than beside the first.

One rule covers both: a missing entry takes a retired entry's place; otherwise it goes directly after the declared entry before it; and the first declared entry, with none before it, anchors where the list's own semantics want the standard — at the front of a script, which runs top to bottom, and at the back of an import list, where the later entry wins.
It changes only where a newly added entry lands, so adopting it moves no entry a consumer already has.

Trigger: the next rule contributing to a list, which would otherwise pick one of the two; or a consumer surprised by the difference.
