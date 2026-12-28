# Casafari SDK

[![PHP SDK CI](https://github.com/sdk-generator/casafari-sdk/actions/workflows/ci.yml/badge.svg?branch=master)](https://github.com/sdk-generator/casafari-sdk/actions/workflows/ci.yml)
[![Composer validation](https://github.com/sdk-generator/casafari-sdk/actions/workflows/composer-validation.yml/badge.svg?branch=master)](https://github.com/sdk-generator/casafari-sdk/actions/workflows/composer-validation.yml)
[![Packagist Version](https://img.shields.io/packagist/v/sdk-generator/casafari-sdk)](https://packagist.org/packages/sdk-generator/casafari-sdk)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)

Unofficial PHP SDK for the **Casafari REST API** (properties, comparables, listing alerts, references, valuation,
market analytics, alert webhooks and feeds).
The code in `src/` is **generated** from the API's OpenAPI contract (`contract/openapi.json`, published by Casafari at
<https://docs.api.casafari.com/openapi.json>) by [sdk-generator](https://github.com/sdk-generator/sdk-generator) and runs on
[sdk-runtime](https://github.com/sdk-generator/sdk-runtime). It provides typed input models and typed response
collections. Regenerate `src/` from the saved contract.

## Install

Version `0.12.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/casafari-sdk:^0.12.0"
```

## Quick start

Fetch the reference types available to your account with a bearer token. Set `CASAFARI_ACCESS_TOKEN` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \CasafariSDK\Api\Api\V1\References\TypesApi;
use \SDKClient\Authentication\{Bearer, Security};
use \SDKRuntime\Connector;

$token = getenv('CASAFARI_ACCESS_TOKEN') ?: throw new RuntimeException('Set CASAFARI_ACCESS_TOKEN.');
$connector = new Connector(
    TypesApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['HTTPBearer' => new Bearer($token)]),
);

$types = TypesApi::get(connector: $connector);
echo count($types), " reference types\n";
```

Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 46 calls and their signatures.

## Upgrading from 0.11.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/casafari-sdk/blob/v0.11.0/README.md) covers the earlier release.

- Import resources from `CasafariSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\CasafariSDK\CasafariSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Use the enum declared on the property. See the [example](docs/OPERATIONS.md#enum-example).

For OAuth2 client credentials, request logging and typed queries, see the [migration guide](docs/OPERATIONS.md#connect-once-or-choose-a-connector-per-call). The CRM API v1 remains on 0.5.x and shares no operations with this API.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## Regenerating

Regenerate from the saved `contract/openapi.json` with the generator installed as a Composer development dependency.

```bash
composer install
composer regenerate
composer regenerate:check
composer test
```

`composer regenerate` replaces `src/`. The check compares it against the saved contract. Both commands run locally
without Casafari credentials. When updating the contract, review changes to the specification and SDK before committing.
[Vendor specification](https://docs.api.casafari.com/openapi.json)

## Releasing

See [RELEASING.md](RELEASING.md). Automated tests mock HTTP; none runs against the live service.
