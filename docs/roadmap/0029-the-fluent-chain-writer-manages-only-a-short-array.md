# The fluent-chain writer manages only a multi-line short array

The php-cs-fixer family edits a consumer's config through `FluentChainWriter`, which manages a call's array argument only when it starts with `[` and spans several lines.
A variable (`->setRules( $rules )`) and long syntax (`->setRules( array() )`) are refused with "is not an array", a single-line array with "is on a single line", and the sync stops.
A config in WordPress style writes long arrays, so it is refused as its own style writes it; a config that builds its rules in a variable has to drop the call altogether, after which the writer appends one of its own.

Direction, not decided: read `array( … )` as an array as well, and write a new entry in the syntax the array already uses.

Trigger: met on 2026-12-23, when a consumer in WordPress style adopted its standard; reopen at the next consumer whose config uses long arrays.
