# Renovate on this repository

The sibling repositories run Renovate, which opens a pull request when a tool, an action or a runner they use has a new release; this one is not on it yet, so its dependency constraints, its workflows' actions and its runner move only when someone moves them by hand.
Adding it means adding the repository to the Renovate installation on the organisation and giving it a config of its own; whether it needs a preset for its tiers, as `coding-standards` ships one, is part of that step.

Trigger: the first update this repository misses because nothing proposed it, or the next time Renovate's setup for the organisation is reviewed.
