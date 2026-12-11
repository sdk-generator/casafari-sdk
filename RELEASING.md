# Releasing Casafari SDK

The root `VERSION` file records the release version. SDK regeneration uses `sdk-generator/sdk-generator ^4.0.0`. The SDK requires `sdk-generator/sdk-runtime ^3.0.0` and `sdk-generator/typed-array ^1.5.0`. Confirm these versions are available from Packagist before publishing the SDK. [Regeneration commands](README.md#regenerating)

- Package: https://packagist.org/packages/sdk-generator/casafari-sdk
- Default branch: `master` (protected)
- PHP: `>=8.4`
- License: MIT for the SDK's own code, with third-party notices in `NOTICE.md`
- Source API contract: the Casafari REST API OpenAPI specification,
  `contract/openapi.json` (from 0.6.0; earlier versions covered the CRM API v1)
- Automated unit tests mock HTTP; no live integration test is performed by CI.

## Future versions

A release is requested only when the owner confirms it, and only when its work is finished and proven; versions are not published piecemeal.

The workflow `.github/workflows/release.yml` runs automatically when a change to the root `VERSION` file
reaches `master`. It can also be run manually from `master`.

1. Create a release PR against `master`, updating `VERSION` to the next
   numeric semantic version (e.g. `0.1.1`; **no** leading `v`).
   Make sure all intended implementation changes are already included.
2. Review the diff, dependency alerts and compatibility impact.
3. Await mandatory GitHub status checks: `test` and `validate`.
   Additional CI jobs cover newer PHP versions, minimum dependencies and
   Composer security advisories. Do not merge with failing checks.
4. Merge the release PR. The publication workflow reads `VERSION`, validates
   the manifest, installs dependencies, runs PHP syntax checks and PHPUnit,
   and audits dependencies **before** creating a Git tag.
5. If the tag is new, the workflow creates `vX.Y.Z` pointing to that precise
   merge commit and publishes GitHub Release notes. Existing tags are
   **never moved or overwritten**. If a tag exists at a different commit,
   publication is skipped, even on manual reruns.
6. Verify the new tag and release in GitHub, then verify synchronization
   at https://packagist.org/packages/sdk-generator/casafari-sdk.
   If webhook sync is delayed, use Packagist's Update action.
7. Smoke-test installation in a clean PHP 8.4+ consumer project:
   
   ```sh
   composer require sdk-generator/casafari-sdk
   ```

## Library-specific points

- Composer determines the package version from the Git tag: do not add a
  `version` field to `composer.json`.
- Do not commit `composer.lock` to this library merely to get CI passing;
  testing lowest and currently resolvable dependency versions is intentional.
- Never embed an API access token in CI, logs, test fixtures or releases.
- Review third-party specifications and the terms under which any copies of
  their material may be redistributed; the MIT license cannot grant rights
  to third-party material.
- Avoid promises of live API compatibility until an authorized integration
  test has actually been performed.
- Packagist versions are immutable. Fix mistakes in a **new** patch release;
  never force-update an already published tag.

Packagist immutability background:
https://blog.packagist.com/immutable-versions-on-packagist/
