# A managed block repeats lines the file already has

A `ManagedBlock` in a line-oriented file writes its lines whether or not the file already holds them outside the block, so a `.gitignore` that already ignored `/vendor/` and the lock lists both twice after the first sync.
It is harmless, since the format composes by concatenation, but nothing tells the consumer which of its own lines the block now makes redundant, so they stay until someone compares by hand.

Direction, not decided: the report names the lines outside the block that equal a line inside it, and changes nothing, since those lines are the consumer's.

Trigger: met on 2026-12-23 on a consumer's `.gitignore`; reopen when a second format with managed blocks shows the same, or a consumer asks.
