# The marker label is `ortho-code-wordpress`

- **Date:** 2026-12-23

## Decision

The managed blocks this package distributes carry the label `ortho-code-wordpress`.
`coding-standards` labels its blocks with the vendor name, `ortho-code`, and the engine keeps the last of two same-label blocks in one file, so the two packages' blocks would replace each other in a repository that declared both.

## Turned down

- `ortho-code`, the vendor name alone: shorter, and the same as the sibling package's, which is exactly the collision.
