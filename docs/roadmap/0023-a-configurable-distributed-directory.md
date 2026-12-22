# A configurable distributed directory

`Package` hardcodes `templates/`, which is what makes a rule structurally unable to point at the package's own config.
Making it a constructor parameter is additive (an optional third argument), so deferring costs nothing later.
Neither known case needs it — variants of a file separate by subdirectory under `templates/` today, and content a tool fetches for itself is not distributed by the engine at all.

Trigger: a real org package needing a different directory name, or one wanting to distribute from its repository root.
