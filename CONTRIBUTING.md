# Contributing

```bash
composer install
composer check   # PHPStan and PHPUnit
```

Read [`docs/directory-structure.md`](docs/directory-structure.md) before adding
files. For a bug fix, add a failing test first. Add user-visible changes to the
`Unreleased` section of `CHANGELOG.md`.

## Releasing

1. In `CHANGELOG.md`, move the `Unreleased` entries under a new
   `## [X.Y.Z] - YYYY-MM-DD` heading and update the links at the bottom.
2. Merge to `main` and wait for the tests to pass.
3. Tag and push:

   ```bash
   git tag -a vX.Y.Z -m vX.Y.Z
   git push origin vX.Y.Z
   ```

The `release` workflow reruns the tests, then creates a GitHub release from the
changelog section. It fails if the changelog has no entry for the tag.
