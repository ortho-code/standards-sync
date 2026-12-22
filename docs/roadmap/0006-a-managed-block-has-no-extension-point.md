# A managed block has no extension point, and how much that hurts depends on the format

A consumer can accept the block, write outside it, or disable the rule — there is nothing in between.
In line-oriented files that is enough, because concatenation *is* composition: a `.gitignore` or `.editorconfig` keeps working when a repo adds its own lines after the block, and the two compose by the format's own rules.
In a structured single-document format it is not: a CI workflow's block effectively owns the whole file, since appending a second top-level mapping after it is invalid YAML, so a repo needing one extra step in that job has no route short of disabling the rule — and disabling is all-or-nothing, because one rule identity covers every block the standard ships.
The same applies to any JSON or single-document YAML artifact a block might carry.

Directions when this is picked up: let a block declare named insertion points a consumer fills; teach `ManagedBlock` per-target composition so a structured format merges rather than concatenates (this is the multi-file-merge question the [compose.yaml candidate](0003-compose-yaml.md) also forces); or leave the mechanism alone and treat it as an authoring rule — a block-delivered workflow should be a *reusable* one that consumers call with their own steps, which needs no engine work at all.
Merging contributions to one list, which composer scripts do since 2026-09-29, is the shape the per-target direction would take for a job's list of steps.

**Answered for GitHub workflows since 2026-09-30** by a structured rule rather than a block: `GitHubWorkflow` holds a workflow to containment, so a repo adds steps, inputs and jobs beside the declared ones ([decision 0062](../decisions/0062-a-workflow-is-held-to-containment.md)).
Still open for every other structured single-document format a block might carry, Bitbucket Pipelines and `compose.yaml` first among them.

Trigger: the first consumer of such a format that needs a variation and is told to disable the rule instead.
