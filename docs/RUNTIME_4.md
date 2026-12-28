# Migrating Casafari to Runtime 4

## DTO imports

In the Runtime 4 preview, named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`ApiTypesV1`](../src/DTOs/ApiTypesV1.php) in this SDK.

```php
use \CasafariSDK\DTOs\ApiTypesV1;
```

This branch is a preview. The [generated API classes](../src/Api) expose the 46 contract operations as static methods. Use the [behavior tests](../Tests/BehaviorTest.php) to try the client with simulated responses.

## Extra response fields

With the matching runtime preview, new JSON fields on a DTO are editable and included in `payload()`. For example, if the server adds a field to a type, you can read it before regenerating the SDK.

```php
$type = $types[0];
if (property_exists($type, 'added_by_the_server')) {
    $value = $type->added_by_the_server;
    unset($type->added_by_the_server); // Leave it out of the next payload.
}
```

## Enum example

For [`Filter`](../src/DTOs/ApiAlertsFeedV1/Filter.php), check that `view` is set before comparing it with [`ApiAlertsSearchFilterV1View`](../src/Enums/ApiAlertsSearchFilterV1View.php). The following Runtime 4 example uses the wire value `city`.

```php
use \CasafariSDK\Enums\ApiAlertsSearchFilterV1View;

$matches = isset($record->view) && $record->view === ApiAlertsSearchFilterV1View::City;
```

## Connect once or choose a connector per call

Set `CASAFARI_ACCESS_TOKEN` in your environment. The first call uses the SDK's default connector. The second explicitly selects a connector for that call only.

```php
use \CasafariSDK\Api\Api\V1\References\TypesApi;
use \CasafariSDK\Api\Api\V1\References\Locations\ByCoordinatesApi;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Query\Api\V1\References\Locations\ByCoordinates\Get as CoordinatesQuery;
use \SDKClient\Authentication\{Bearer, Security};
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

$token = getenv('CASAFARI_ACCESS_TOKEN') ?: throw new RuntimeException('Set CASAFARI_ACCESS_TOKEN.');
$connector = new Connector(
    CasafariSDK::SERVERS[0]['url'],
    http_errors: true,
    headers: new Headers(['Accept' => 'application/json']),
    security: new Security(['HTTPBearer' => new Bearer($token)]),
);
CasafariSDK::connect($connector);

$types = TypesApi::get();

$query = new CoordinatesQuery([
    'latitude' => 41.3874,
    'longitude' => 2.1686,
]);
$location = ByCoordinatesApi::get($query, connector: $connector);
```

Keep separate connectors for different accounts. Supply `connector:` on each call when requests can overlap. Generated operations require `http_errors: true`. Catch `SDKRuntime\ApiException` to inspect the PSR-7 response via `$error->response` and the decoded error via `$error->error`.

## OAuth2 client credentials

To use OAuth2, supply this `$security` as the connector's `security` argument. The provider requests a bearer token when needed and reuses it until renewal.

```php
use \SDKClient\Authentication\{Bearer, Security};
use \SDKClient\Authentication\OAuth2\ClientCredentials;

$oauth = new ClientCredentials(
    'https://api.casafari.com/oauth/token',
    getenv('CASAFARI_CLIENT_ID') ?: throw new RuntimeException('Set CASAFARI_CLIENT_ID.'),
    getenv('CASAFARI_CLIENT_SECRET') ?: throw new RuntimeException('Set CASAFARI_CLIENT_SECRET.'),
    scopes: ['api'],
);
$security = new Security(['OAuth2ClientCredentials' => new Bearer($oauth)]);
```

## Validation and responses

PHP checks native property types on assignment. Schema constraints run when the request is built. For example, assigning `$query->latitude = 91.0` succeeds, then the call throws `SDKRuntime\Models\ValidationException` before the transport receives it.

A partial response can be read even if a required field is missing. Converting that DTO into an outgoing payload with `$dto->payload()` checks required fields. A malformed response that cannot be hydrated raises `SDKRuntime\ApiException` with the original response and the decoding error available through `getPrevious()`.

## Request and status logging

Pair a request callback with a status hook in the connector. `EchoMiddleware` writes to standard output. `LogMiddleware` uses the PHP error log.

```php
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Middlewares\LogMiddleware;
use \SDKClient\Hooks;
use \SDKRuntime\Connector;

$logger = new LogMiddleware();
$connector = new Connector(
    CasafariSDK::SERVERS[0]['url'],
    http_errors: true,
    security: $security,
    middleware: [$logger->beforeRequest(...)],
    hooks: new Hooks(afterResponse: $logger->afterResponse(...)),
);
```

The status hook receives the HTTP status code. The log omits headers, query strings and bodies, including credentials sent to `/login` and tokens in its response. Restrict access to logs because paths can contain identifiers.
