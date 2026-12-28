# Casafari SDK operations and migration

[All 46 operations](#operation-index) are available under `CasafariSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`ApiTypesV1`](../src/DTOs/ApiTypesV1.php) in this SDK.

```php
use \CasafariSDK\DTOs\ApiTypesV1;
```

The [generated API classes](../src/Api) expose the 46 contract operations as static methods. Use the [behavior tests](../Tests/BehaviorTest.php) to try the client with simulated responses.

## Extra response fields

New JSON fields on a DTO are editable and included in `payload()`. For example, if the server adds a field to a type, you can read it before regenerating the SDK.

```php
$type = $types[0];
if (property_exists($type, 'added_by_the_server')) {
    $value = $type->added_by_the_server;
    unset($type->added_by_the_server); // Leave it out of the next payload.
}
```

## Enum example

For [`Filter`](../src/DTOs/ApiAlertsFeedV1/Filter.php), check that `view` is set before comparing it with [`ApiAlertsSearchFilterV1View`](../src/Enums/ApiAlertsSearchFilterV1View.php). This example uses the wire value `city`.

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

## Operation index

| Operation | HTTP | Path | Method under `CasafariSDK\Api` |
| --- | --- | --- | --- |
| List agents alert feeds | GET | `/alerts-api/crm/alert-feeds` | [`AlertsApi\Crm\AlertFeedsApi::get()`](../src/Api/AlertsApi/Crm/AlertFeedsApi.php#L15) |
| Activate feeds | POST | `/alerts-api/crm/alert-feeds/activate` | [`AlertsApi\Crm\AlertFeeds\ActivateApi::post()`](../src/Api/AlertsApi/Crm/AlertFeeds/ActivateApi.php#L16) |
| Deactivate feeds | POST | `/alerts-api/crm/alert-feeds/deactivate` | [`AlertsApi\Crm\AlertFeeds\DeactivateApi::post()`](../src/Api/AlertsApi/Crm/AlertFeeds/DeactivateApi.php#L13) |
| Set CRM webhook URL | PUT | `/alerts-api/crm/webhook` | [`AlertsApi\Crm\WebhookApi::put()`](../src/Api/AlertsApi/Crm/WebhookApi.php#L17) |
| Rotate CRM signing secret | POST | `/alerts-api/crm/webhook/rotate-secret` | [`AlertsApi\Crm\Webhook\RotateSecretApi::post()`](../src/Api/AlertsApi/Crm/Webhook/RotateSecretApi.php#L16) |
| List feeds | GET | `/alerts-api/feeds` | [`AlertsApi\FeedsApi::get()`](../src/Api/AlertsApi/FeedsApi.php#L19) |
| Create feed | POST | `/alerts-api/feeds` | [`AlertsApi\FeedsApi::post()`](../src/Api/AlertsApi/FeedsApi.php#L42) |
| Delete feed | DELETE | `/alerts-api/feeds/{feed_id}` | [`AlertsApi\FeedsApi::deleteByFeedId()`](../src/Api/AlertsApi/FeedsApi.php#L66) |
| Get feed | GET | `/alerts-api/feeds/{feed_id}` | [`AlertsApi\FeedsApi::getByFeedId()`](../src/Api/AlertsApi/FeedsApi.php#L89) |
| Update feed | PUT | `/alerts-api/feeds/{feed_id}` | [`AlertsApi\FeedsApi::putByFeedId()`](../src/Api/AlertsApi/FeedsApi.php#L112) |
| Set webhook URL | PUT | `/alerts-api/webhooks` | [`AlertsApi\WebhooksApi::put()`](../src/Api/AlertsApi/WebhooksApi.php#L17) |
| Rotate signing secret | POST | `/alerts-api/webhooks/rotate-secret` | [`AlertsApi\Webhooks\RotateSecretApi::post()`](../src/Api/AlertsApi/Webhooks/RotateSecretApi.php#L16) |
| Search comparables (v1) | POST | `/api/v1/comparables/search` | [`Api\V1\Comparables\SearchApi::post()`](../src/Api/Api/V1/Comparables/SearchApi.php#L15) |
| Get feeds list (v1) | GET | `/api/v1/listing-alerts/feeds` | [`Api\V1\ListingAlerts\FeedsApi::get()`](../src/Api/Api/V1/ListingAlerts/FeedsApi.php#L30) |
| Create feed (v1) | POST | `/api/v1/listing-alerts/feeds` | [`Api\V1\ListingAlerts\FeedsApi::post()`](../src/Api/Api/V1/ListingAlerts/FeedsApi.php#L53) |
| Delete feed (v1) | DELETE | `/api/v1/listing-alerts/feeds/{id}` | [`Api\V1\ListingAlerts\FeedsApi::deleteById()`](../src/Api/Api/V1/ListingAlerts/FeedsApi.php#L77) |
| Get alerts by feed (v1) | GET | `/api/v1/listing-alerts/feeds/{id}` | [`Api\V1\ListingAlerts\FeedsApi::getById()`](../src/Api/Api/V1/ListingAlerts/FeedsApi.php#L100) |
| Update feed (v1) | PUT | `/api/v1/listing-alerts/feeds/{id}/update` | [`Api\V1\ListingAlerts\Feeds\ById\UpdateApi::putById()`](../src/Api/Api/V1/ListingAlerts/Feeds/ById/UpdateApi.php#L16) |
| Search alerts (v1) | POST | `/api/v1/listing-alerts/search` | [`Api\V1\ListingAlerts\SearchApi::post()`](../src/Api/Api/V1/ListingAlerts/SearchApi.php#L17) |
| Get property by listing IDs (v1) | POST | `/api/v1/properties/match-by-listings` | [`Api\V1\Properties\MatchByListingsApi::post()`](../src/Api/Api/V1/Properties/MatchByListingsApi.php#L15) |
| Search properties (v1) | POST | `/api/v1/properties/search` | [`Api\V1\Properties\SearchApi::post()`](../src/Api/Api/V1/Properties/SearchApi.php#L23) |
| Get property by ID (v1) | GET | `/api/v1/properties/search/{property_id}` | [`Api\V1\Properties\SearchApi::getByPropertyId()`](../src/Api/Api/V1/Properties/SearchApi.php#L49) |
| Create a smart link (BETA) (v1) | POST | `/api/v1/properties/smart-links` | [`Api\V1\Properties\SmartLinksApi::post()`](../src/Api/Api/V1/Properties/SmartLinksApi.php#L15) |
| Get agencies (v1) | GET | `/api/v1/references/agencies` | [`Api\V1\References\AgenciesApi::get()`](../src/Api/Api/V1/References/AgenciesApi.php#L16) |
| Get agents (v1) | GET | `/api/v1/references/agents` | [`Api\V1\References\AgentsApi::get()`](../src/Api/Api/V1/References/AgentsApi.php#L16) |
| Get conditions (v1) | GET | `/api/v1/references/conditions` | [`Api\V1\References\ConditionsApi::get()`](../src/Api/Api/V1/References/ConditionsApi.php#L15) |
| Get features (v1) | GET | `/api/v1/references/features` | [`Api\V1\References\FeaturesApi::get()`](../src/Api/Api/V1/References/FeaturesApi.php#L15) |
| Get locations (v1) | POST | `/api/v1/references/locations` | [`Api\V1\References\LocationsApi::post()`](../src/Api/Api/V1/References/LocationsApi.php#L15) |
| Get location by passed coordinates (v1) | GET | `/api/v1/references/locations/by-coordinates` | [`Api\V1\References\Locations\ByCoordinatesApi::get()`](../src/Api/Api/V1/References/Locations/ByCoordinatesApi.php#L16) |
| Get locations typeahead suggestions scoped by country code (v1) | POST | `/api/v1/references/locations/typeahead` | [`Api\V1\References\Locations\TypeaheadApi::post()`](../src/Api/Api/V1/References/Locations/TypeaheadApi.php#L15) |
| Get sources (v1) | GET | `/api/v1/references/sources` | [`Api\V1\References\SourcesApi::get()`](../src/Api/Api/V1/References/SourcesApi.php#L16) |
| Get types (v1) | GET | `/api/v1/references/types` | [`Api\V1\References\TypesApi::get()`](../src/Api/Api/V1/References/TypesApi.php#L15) |
| Get zipcode boundary by zipcode and country code (v1) | POST | `/api/v1/references/zipcode-boundary` | [`Api\V1\References\ZipcodeBoundaryApi::post()`](../src/Api/Api/V1/References/ZipcodeBoundaryApi.php#L15) |
| Search estimated prices (v1) | POST | `/api/v1/valuation/comparables-prices` | [`Api\V1\Valuation\ComparablesPricesApi::post()`](../src/Api/Api/V1/Valuation/ComparablesPricesApi.php#L15) |
| Initialize an AI Builder session (v2) | POST | `/api/v2/comparables/ai-builder` | [`Api\V2\Comparables\AiBuilderApi::post()`](../src/Api/Api/V2/Comparables/AiBuilderApi.php#L15) |
| Search new development comparables (v2) | POST | `/api/v2/comparables/new-developments/search` | [`Api\V2\Comparables\NewDevelopments\SearchApi::post()`](../src/Api/Api/V2/Comparables/NewDevelopments/SearchApi.php#L15) |
| Search comparables (v2) | POST | `/api/v2/comparables/search` | [`Api\V2\Comparables\SearchApi::post()`](../src/Api/Api/V2/Comparables/SearchApi.php#L15) |
| Search properties (v2) | POST | `/api/v2/properties/search` | [`Api\V2\Properties\SearchApi::post()`](../src/Api/Api/V2/Properties/SearchApi.php#L17) |
| Login | POST | `/login` | [`LoginApi::post()`](../src/Api/LoginApi.php#L16) |
| Analysis | POST | `/market-analytics-api/analysis` | [`MarketAnalyticsApi\AnalysisApi::post()`](../src/Api/MarketAnalyticsApi/AnalysisApi.php#L17) |
| Bedrooms Distribution | POST | `/market-analytics-api/distributions/bedrooms` | [`MarketAnalyticsApi\Distributions\BedroomsApi::post()`](../src/Api/MarketAnalyticsApi/Distributions/BedroomsApi.php#L17) |
| Price Distribution | POST | `/market-analytics-api/distributions/prices` | [`MarketAnalyticsApi\Distributions\PricesApi::post()`](../src/Api/MarketAnalyticsApi/Distributions/PricesApi.php#L17) |
| Properties Distribution | POST | `/market-analytics-api/distributions/properties` | [`MarketAnalyticsApi\Distributions\PropertiesApi::post()`](../src/Api/MarketAnalyticsApi/Distributions/PropertiesApi.php#L16) |
| Time On Market Distribution | POST | `/market-analytics-api/distributions/time-on-market` | [`MarketAnalyticsApi\Distributions\TimeOnMarketApi::post()`](../src/Api/MarketAnalyticsApi/Distributions/TimeOnMarketApi.php#L17) |
| Time Series | POST | `/market-analytics-api/time-series` | [`MarketAnalyticsApi\TimeSeriesApi::post()`](../src/Api/MarketAnalyticsApi/TimeSeriesApi.php#L16) |
| Refresh Token | GET | `/refresh-token` | [`RefreshTokenApi::get()`](../src/Api/RefreshTokenApi.php#L14) |
