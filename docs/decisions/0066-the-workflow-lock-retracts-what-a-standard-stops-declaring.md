# The workflow lock, and retracting what a standard stops declaring

- **Date:** 2026-09-30
- **Area:** [rules/](../rules/README.md), the GitHub family; [design.md](../design.md), the lock

## Decision

`GitHubWorkflow` contributes to the [lock](0050-a-lock-records-what-list-contributions-declared.md) under the list key `workflow`, recording a JSON Pointer (RFC 6901) for every node its template declares, spelled by `WorkflowPointer`: a mapping key by name, a step by its id, a scalar list item by its value — `/jobs/checks/steps/setup-php` is a step, `/on/push/branches/release~1**` the pattern `release/**`.
A key's or a step's pointer carries no value, so a standard raising an action or changing a scalar retracts nothing, the new value applying as every declared one does; a list item's pointer is its value, so a raised runner label retires the old one, which the raise has already replaced unless the project holds both.
A retired pointer the project's file still has is taken out with whatever the project added inside it, as a retired composer command goes with its arguments: a key or a job by `removeEntry`, a step found by its id by `removeItem`, and a list item by `removeScalarItem`, a new writer edit for block and one-line flow lists.
The explanation names each: `The job "checks" still runs the step "lint", which the standard no longer declares.`

**Order.** Retraction waits until the project holds everything declared, then goes outermost first, so a retired job takes its retired keys with it, and a retired node goes from a holder that already has the declared nodes beside it.
A retired node is its holder's last only where the standard now declares the holder with nothing under it, and the holder then takes that declared value: an event whose declared filter was retired goes back to no filters.
A value spelled without nodes that holds only retired ones takes the declared value too, since nothing of the project's is left in it: a filter written as a string naming a retired pattern becomes the declared list, and triggers written as a string or a list naming only retired events become the declared triggers; triggers naming one of the project's own beside them are still refused, as before.

**An empty node GitHub rejects is refused in a template**: a `jobs` key with no jobs, a `steps` key with no steps, a filter with no patterns.
A retraction leaving one of those would write a workflow GitHub rejects, and a template holding one is already one GitHub rejects, so a declared holder always keeps a node after its retired ones go.
Where no declared value can stand in, sync refuses, naming the node.

**Two declarations of one workflow file** are refused until they can be combined, which is the next cut ([0067](0067-two-declarations-of-one-workflow-combine.md)).

## Turned down

- Leaving a node the retraction cannot edit away as the project's own: it keeps what the standard stopped declaring.
- Refusing the sync over it: for a case only an invalid template produces.
