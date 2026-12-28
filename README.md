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

## Runtime 4 preview

Import [`ApiTypesV1`](docs/RUNTIME_4.md#dto-imports) from `CasafariSDK\DTOs`. Check [extra response fields](docs/RUNTIME_4.md#extra-response-fields) before reusing a DTO in a request.

Use [`ApiAlertsSearchFilterV1View`](docs/RUNTIME_4.md#enum-example) for `ApiAlertsFeedV1\Filter::$view`.

This branch uses [static resource methods](src/Api) and a connector. See [the migration guide](docs/RUNTIME_4.md) for authentication and setup. With a configured connector, fetch the available reference types in one call.

```php
use \CasafariSDK\Api\Api\V1\References\TypesApi;

$types = TypesApi::get(connector: $connector);
```

PHP checks native property types on assignment. The runtime validates request fields before sending them. The [tests](Tests/BehaviorTest.php) use simulated HTTP responses.

## Published 0.11.0 on Runtime 3

The installation, authentication, operation, error and middleware examples below apply to version 0.11.0.

> **0.6.0 replaced the CRM API v1 with this API.** The two share no operations. For the CRM API v1 use 0.5.x.

## Installation

PHP 8.4 or later. The package uses sdk-runtime 3.x.

```bash
composer require sdk-generator/casafari-sdk
```

## Setup and authentication

The production server (`https://api.casafari.com`) is the default. The API declares two security schemes; give the
SDK whichever you have, keyed by the scheme's name.

**OAuth2 client credentials.** Create a client in Casafari's Settings under API Clients. Set
`CASAFARI_CLIENT_ID` and `CASAFARI_CLIENT_SECRET` in the environment. The runtime obtains a token and caches it
until it nears the expiry reported by the token endpoint.

```php
use CasafariSDK\Client;
use CasafariSDK\Configuration;
use SDKGenerator\Runtime\Security\{OAuth2Client, OAuth2ClientCredentials, OAuth2Endpoints, OAuth2Options, SecurityCredentials};

$clientId = getenv('CASAFARI_CLIENT_ID');
$clientSecret = getenv('CASAFARI_CLIENT_SECRET');
if ($clientId === false || $clientSecret === false) {
    throw new RuntimeException('Set CASAFARI_CLIENT_ID and CASAFARI_CLIENT_SECRET.');
}

$configuration = new Configuration();
$configuration->securityCredentials = new SecurityCredentials([
    'OAuth2ClientCredentials' => new OAuth2ClientCredentials(
        new OAuth2Endpoints('https://api.casafari.com/oauth/token'),
        new OAuth2Client($clientId, $clientSecret),
        new OAuth2Options(scopes: ['api']),
    ),
]);

$client = Client::connect($configuration);
```

**Bearer token.** `POST /login` returns an `access_token` and a `refresh_token`; pass the access token as a string
and renew it yourself with `GET /refresh-token`:

```php
$configuration->securityCredentials = new SecurityCredentials(['HTTPBearer' => $accessToken]);
```

`Configuration` also takes `httpClient` (any PSR-18 client), `middleware`, `retryPolicy`, `redirectPolicy`; see the
[runtime documentation](https://github.com/sdk-generator/sdk-runtime/tree/main/docs).

## Calling operations

Each route is one class under `CasafariSDK\Resources\` (instance). Static facades mirror the paths under `CasafariSDK\`.
For routes beginning with `/api`, the static classes are under `CasafariSDK\Api\`. Request bodies and
query parameters use separate inputs.

```php
use CasafariSDK\Params\Query\Api\V1\References\Locations\ByCoordinates\Get as ByCoordinates;
use CasafariSDK\Resources\Api\V1\References\Locations\ByCoordinates as LocationByCoordinates;

$params = new ByCoordinates(latitude: 41.3874, longitude: 2.1686);

$location = $client->resource(LocationByCoordinates::class)->get($params);   // ReferenceLocationV1
if (isset($location->name)) {
    echo $location->name, PHP_EOL;
}
```

Or with the facade, configured once:

```php
\CasafariSDK\CasafariAPISDK::configure($configuration);
$types = \CasafariSDK\Api\V1\References\Types::get();
```

A body can also be built from decoded JSON: `new RequestSchema($jsonObject)`. Reading a property that was never set
throws; test with `isset()`.

## Errors

| Exception | When |
| --- | --- |
| `SDKGenerator\Runtime\ApiException` | The API answered with a failing status. `$e->getCode()` is the status, `$e->response->body` the raw body. |
| `SDKGenerator\Runtime\InvalidResponseException` | A success body cannot be decoded into the declared PHP types. For example, the body contains invalid JSON or an unknown enum case. `$e->response` keeps the raw answer. |
| `UnexpectedValueException` / `TypeError` | A value fails a rule or its PHP type check while you construct or assign an input. |

An input's properties are checked when assigned, so `$login->password = ''` fails immediately. An operation serializes
the resulting input. To explicitly recheck a parameter object, call `$params->validate()`. To check a request DTO's
required fields and nested values before sending, call `$body->validateForRequest()`.

Decoding can leave a missing response field uninitialized. Use `isset()` before reading data the server may omit.
To check required fields and schema rules on a returned DTO, call `$answer->validateForResponse()`. For a typed
collection, `$list->validateContents()` checks the stored types and its collection rules. Validate individual DTOs when
you need their field rules checked. [Runtime validation](https://github.com/sdk-generator/sdk-runtime/blob/main/docs/validation.md)

## Middleware

`CasafariSDK\Middlewares\LogMiddleware` (error log) and `EchoMiddleware` (standard output) show requests and responses.
They implement the runtime's `HttpMiddlewareInterface`. They log URLs and bodies, including data returned by login.

```php
$configuration->middleware = [new \CasafariSDK\Middlewares\LogMiddleware()];
```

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
