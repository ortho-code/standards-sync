# Bitbucket Pipelines

Containment for the other CI format a standard ships, the answer `GitHubWorkflow` gave a managed block that owns its file ([decision 0062](../decisions/0062-a-workflow-is-held-to-containment.md)), and the [block extension-point entry](0006-a-managed-block-has-no-extension-point.md) names it as still open.
It takes the same YAML reader and writer, with the core it shares with `GitHubWorkflow` extracted rather than copied, and step identity is its first question, as it was there.
Its design phase re-assesses `aeliot/yaml-token`, the candidate the YAML reader's backend re-assessment named for next time.

Trigger: the first consumer on Bitbucket Pipelines that needs a variation of a shipped pipeline, the runtime image first.
