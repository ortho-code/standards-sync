# A GitHub workflow is held to containment, not to a managed block

- **Date:** 2026-09-30
- **Partly replaced** by [0064](0064-github-minimum-versions-and-the-adoption-order.md) on 2026-09-30 (the order steps are adopted in, refining decision 1) and [0065](0065-the-projects-workflow-additions-are-never-guarded.md) on 2026-09-30 (decisions 2 and 3 reversed before they were built).
- **Area:** [rules/](../rules/README.md), the GitHub family; [roadmap 0006](../roadmap/0006-a-managed-block-has-no-extension-point.md)

## Decision

A rule that enforces that a consumer's workflow **contains** the declared one: everything the template declares is present, and the project may add more; action refs and runner labels are minimum versions; and sync edits the file's own text in place, never re-printing it.

**Verified facts** (read 2026-09-30 from GitHub's workflow syntax reference and GitHub's own parsers — `actions/languageservices`' `workflow-parser` and the C# parser in `actions/runner` — and from Renovate 44.125.1's source):

- **Order.** Steps run in order ("Steps are executed in order and are dependent on each other"), except the `background` and `parallel` steps added in 2026-06; jobs run in parallel, so their order means nothing; `runs-on` labels are AND-ed and held as a set; `on` events and `types` are OR-ed.
  Branch, tag and path filters are ordered once `!` is used: "The order that you define patterns matters. A matching negative pattern (prefixed with `!`) after a positive match will exclude the Git ref."
- **Identity.** Job ids are unique within `jobs`, and every mapping rejects keys that differ only in case.
  A step `id` is unique within its `steps` list; a step `name` is optional and not unique, and one action may run in several steps — so a step has no stable identity unless it declares an `id`.
- **Equivalent forms**, from the parser's converters: `on: push` = `on: [push]` = `on: {push: null}` = `on: {push: {}}`; `needs: a` = `needs: [a]`; a filter takes a single string or a list; `runs-on: x` = `runs-on: [x]`; an absent `if` is `success()`.
- **YAML.** Anchors and aliases are supported since 2025-09-18; merge keys are not; a file holds one document; `on` reads as the string `on`, the YAML 1.2 core schema having no `on` boolean.
- **Where more is less.** "A job that is skipped will report its status as "Success". It will not prevent a pull request from merging, even if it is a required check.", and "If a job fails or is skipped, all jobs that need it are skipped" — whereas a workflow skipped by branch or path filtering leaves its required checks pending, blocking the merge.
  Adding `tags` to a `push` that only filtered `branches` stops branch pushes from triggering it at all, and adding `types` to `pull_request` replaces its three default types.
- **Renovate's edits.** An action update rewrites `owner/repo[/path]@<new>`, or `@<sha> # <new>` when digests are pinned; a runner update rewrites `<name>-<new>`.
  Its `github-runners` datasource knows `ubuntu`, `macos` and `windows`, never updates `-latest`, and orders with Docker versioning: a suffix after the version (`-arm`, `-intel`) is a compatibility class that must match, so `24.04-arm` only ever moves to `26.04-arm`.

**Measured.** Against 29 workflow files from 8 widely used PHP libraries: 82% of steps carry a `name` and 3% an `id`; the additions projects make to a checks job are overwhelmingly extra `setup-php` inputs (`extensions` in half of them, `tools`, `ini-values`); a PHP matrix replaces the declared `php-version` with an expression in 13 of 28 `setup-php` steps.
A throwaway containment prototype over twelve variations of a standard's workflow confirmed the common additions stay in sync and found the five cases the decisions below settle: weakening additions, step identity, digest-pin comments, expressions in declared values, and equivalent forms.

**Decisions.**

1. **A declared step is identified by its `id`**, which a standard's template must give every step.
   A project's step without that `id` is adopted when it contains the declared step, the first in order when two do, and sync adds the `id` to it — so a workflow written before ids, whether a synced block or a project's own, gains ids rather than duplicates.
   *Rejected*: matching a `uses` step by its action, which binds a declared checkout to a project's second checkout of another repository; matching a `run` step by its text, which turns a project's edit of a declared script into a missing step plus one of the project's own, and duplicates it on sync.
2. **Additions are the project's, except those that can make a declared job or step not run, or not fail, without failing loudly**: `if` and `continue-on-error` on a declared job or step, `needs` added to a declared job, and labels added to a declared `runs-on` are drift, and sync removes them.
   *Rejected*: every addition allowed, which lets `continue-on-error: true` make the checks unable to fail; a closed list of allowed additions, which fails closed on every key GitHub adds and ties consumers to engine releases again.
   *(Reversed the same date before it was built: the project's additions are never guarded — see [0065](0065-the-projects-workflow-additions-are-never-guarded.md).)*
3. **A declared trigger's filter lists may gain entries while neither side holds a `!` pattern, and are exact once either does; a filter key added to a declared event is drift.** Pattern order matters only once `!` is used, and an added filter key narrows the trigger or silences it.
   *(Reversed with decision 2.)*
4. **Declared scalars are exact, expressions included**: `php-version: ${{ matrix.php }}` in place of a declared literal is drift, and a matrix belongs in a job of the project's own.
   *Rejected*: letting an expression satisfy any declared scalar, which lets `${{ '7.4' }}` through.
5. **GitHub's equivalent forms are normalised; a shape sync cannot edit into the declared form is refused**, naming the node and what to write.
   *Rejected*: restructuring the node, which rewrites the project's formatting for a case two of the sampled files show.
6. **Minimum versions.** A tag compares on the components both sides spell, so `v7` satisfies `v7.2.0` as a moving major tag does; a digest pin compares by the version in its comment and is kept verbatim; the action, path included, must match exactly; local, same-repository and `docker://` references are exact.
   A ref naming no orderable version — a branch, a bare SHA — is drift, and sync writes the declared one.
   Runner labels compare within one name and suffix; `-latest` and unversioned labels are exact.
7. **A template's comments are written when the file is created and when a missing element is inserted**, travelling with that element, and are never enforced afterwards.
8. **The rule can take over a managed block**: given the block's label, it removes that label's two marker lines on the first sync and keeps the content.
   A migration aid only.
9. **A declared step the project moved before another declared step is drift, and sync refuses**, naming the step to move: a moved step changes what the project's own steps between them see.
   *Rejected*: moving the step's text, which edits across the project's own steps.

The reader behind all of this is [0063](0063-the-github-workflow-reader-decodes-each-value-alone.md).

## Why

A standard that ships a CI workflow as a managed block owns the whole file, because a single-document YAML block cannot be followed by more of the document (the [roadmap's block extension-point entry](../roadmap/0006-a-managed-block-has-no-extension-point.md)).
So a repository can add nothing to a declared job — no step, no input, no service, no job of its own beside it — and it cannot take an action or runner update ahead of the standard: a bot updating the synced copy fails `sync --check` until a release of the standard carries the same update, which ties every consumer's CI to that release cycle.
Both are one mismatch: a block is a copy, and the engine's positioning is floors, not copies ([design.md](../design.md)).

## Turned down

- Minimum versions inside `ManagedBlock`, a `floors:` kind passed to the generic rule: GitHub knowledge on a rule that also places `.gitignore` blocks, and additions stay impossible.
- Insertion points inside the block: only the places a standard foresaw, with no way to add an input or a service, and versions still exact.
- A reusable workflow or composite action the standard ships and consumers call: GitHub composes only at job or step boundaries, and the called ref is a second version channel beside the composer requirement.
- Keeping the block and treating the failing bot pull request as the signal that a release is due, or having the bot skip the managed files: both leave the consumer on the standard's release cycle.

## Built

**The writer, 2026-09-30: narrow edits, new content in the target's own style.**
`Formats/Yaml/YamlTreeWriter` makes seven edits over a located tree, string in and string out like `JsonObjectWriter`: replace a single-line scalar, keeping or dropping the comment after it; replace an entry's value; add an entry to a mapping, or to a key holding nothing; insert an item before another or after the last; append a scalar to a block sequence or a one-line flow sequence; and remove an item or an entry with the comment lines directly above it, the dash moving to an item's next key when the removed key opened it.
An edit the document's shape does not allow is refused, naming the path; removing a mapping's only entry or a sequence's only item is refused too, since what holds it is what should go.
New content comes from a `YamlFragment`: an entry, an item or a value taken from a source document, or a scalar entry or item built from its text.
It is written in the target document's `YamlStyle`, read from the document itself as the unit a nested mapping steps in by, where a sequence's dashes stand against their key, and where an item's content starts after its dash, each the one the document uses most; an inserted item takes its own sequence's dash style where the sequence shows one.
Nesting steps in by the target's unit rather than the source's, while the further lines of a scalar are shifted with their owner and never rescaled, so a script's own indentation reaches the target unchanged; the comment lines directly above an entry or an item travel with it, and blank lines inside it stay.
**The writer never takes a line break away.** Inserted lines end in the document's line ending, and a last line without one gains it when anything is inserted after it; a removal leaves the remaining lines' endings as they were.
Found by the corpus run below: keeping a document without a final line break that way, as the first cut did, inserted a template's `run: |` script without its final line break when it became the document's last value, a value sync could never make match the template's.
**Checked** over the same corpus with the production classes: 16,798 edits across nine kinds — adding a key to a job, removing each job key, inserting a step with a nested `with` and a block scalar and a plain `run` step at the start, middle and end of every job, removing each step, raising every action ref, adding an input to every `with` and a `with` block to every step without one, and adding a pattern to every trigger filter — each parsing to exactly the expected data and touching no line outside the edit, with four refusals, all designed: three mappings holding only the entry to remove, one filter written as a string.

**The rule's core, 2026-09-30: keys, jobs, steps and exact values.**
`Rules/GitHub/Workflow/GitHubWorkflow` over four supporting classes: `DeclaredWorkflow` holds the template and refuses at construction a step without an id, a step id its job declares twice, or a workflow the reader refuses; `WorkflowContainment` walks the declared workflow against the project's and finds the first place the project falls short; `WorkflowDifference` carries that shortfall's explanation beside the edit that resolves it; `WorkflowSyntax` holds the parts of GitHub's syntax the walk reads — where jobs and their steps are, and what names a step.
`apply()` resolves the first difference and walks again until none is left, so a second sync finds nothing and returns its input; the passes are bounded by the declared workflow's size, and running out of them is an engine bug by construction.
An absent file is written as the template reads, comments included.
A declared key must be present, and a key declared with nothing under it asks for the key alone; a value the project left empty takes the declared one whole.
A job's steps are found by id in declared order: a missing step goes in after the declared step before it, or first; a step without an id that holds the declared step, its id aside, is adopted and gains the id as its last key, since a step's key order means nothing; a declared step found before its predecessor is refused (decision 9).
A list of scalars must hold the declared items, a missing one appended; every other value is exact for now, action refs included, and a single-line scalar is corrected in place with the template's text while anything else has its value replaced.
A shape sync cannot edit into the declared form — a list where a mapping is declared — is refused through the writers' existing `RuntimeException`, so no new refusal mechanism was needed.
What this cut left to the next ones: minimum versions (decision 6), weakening additions and trigger filters (decisions 2 and 3, where an added filter key is still the project's here), GitHub's equivalent forms (decision 5), and the lock, which is what lets a step the standard stops declaring be retracted.
A standard may also want to ship a workflow as a template the project completes with filters of its own; the filter decision leaves room for the standard to mark a trigger as the project's to filter, designed when a standard needs it.

**GitHub's equivalent spellings, 2026-09-30 (decision 5).**
`WorkflowSyntax::canonical()` spells a value the way GitHub reads all its spellings of it: triggers written as a string or a list become a mapping of events; a job's `needs` and `runs-on` and an event's filters read a single string as a list holding it; a job's `environment` reads a string as its name and its `container` as its image; a condition reads the same without its `${{ }}`.
The walk compares in that spelling, so every equivalent form passes as it is written.
A value written `~`, `{}` or `[]` holds nothing and takes the declared value whole.
Where a spelling cannot hold what is declared: a differing environment or container string is replaced by the declared mapping, since the string holds nothing the mapping lacks; triggers written as a list where a declared one is filtered are refused, since rewriting them as a mapping could lose the project's own; a single value where the standard declares more items is refused, since it cannot take a second one.
A declared list, block or flow, or a single string at a place that reads it as a list, must have each item among the project's, a missing one appended.
A job's `runs-on` has each declared label met by one of the project's of its kind at its version or later; the project's own labels beside it stay, and a list meeting none is replaced whole.
