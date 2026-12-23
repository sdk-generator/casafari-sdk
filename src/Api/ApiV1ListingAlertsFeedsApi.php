<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\{ApiGetV1ListingAlertsFeedsIdResponse200, ApiGetV1ListingAlertsFeedsResponse200};
use \CasafariSDK\DTO\{
    ApiAlertsFeedV1, ApiDeleteV1ListingAlertsFeedsIdResponse200, ApiDeleteV1ListingAlertsFeedsIdResponse401,
    ApiDeleteV1ListingAlertsFeedsIdResponse403, ApiDeleteV1ListingAlertsFeedsIdResponse404,
    ApiGetV1ListingAlertsFeedsIdResponse400, ApiGetV1ListingAlertsFeedsIdResponse401,
    ApiGetV1ListingAlertsFeedsIdResponse403, ApiGetV1ListingAlertsFeedsIdResponse404,
    ApiGetV1ListingAlertsFeedsResponse401, ApiGetV1ListingAlertsFeedsResponse403,
    ApiPostV1ListingAlertsFeedsResponse400, ApiPostV1ListingAlertsFeedsResponse401,
    ApiPostV1ListingAlertsFeedsResponse403
};
use \CasafariSDK\Query\{ApiGetV1ListingAlertsFeedsIdQuery, ApiGetV1ListingAlertsFeedsQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ApiV1ListingAlertsFeedsApi extends CasafariSDK
{
    public static function get(
        ?ApiGetV1ListingAlertsFeedsQuery $query = null,
        ?Connector $connector = null,
    ): ApiGetV1ListingAlertsFeedsResponse200 {
        /** @var ApiGetV1ListingAlertsFeedsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v1/listing-alerts/feeds',
            query: $query,
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => ApiGetV1ListingAlertsFeedsResponse200::class, 401 => ApiGetV1ListingAlertsFeedsResponse401::class, 403 => ApiGetV1ListingAlertsFeedsResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        ApiAlertsFeedV1|null $body = null,
        ?Connector $connector = null,
    ): ApiAlertsFeedV1 {
        /** @var ApiAlertsFeedV1 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v1/listing-alerts/feeds',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [201 => ApiAlertsFeedV1::class, 400 => ApiPostV1ListingAlertsFeedsResponse400::class, 401 => ApiPostV1ListingAlertsFeedsResponse401::class, 403 => ApiPostV1ListingAlertsFeedsResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?Connector $connector = null,
    ): ApiDeleteV1ListingAlertsFeedsIdResponse200 {
        /** @var ApiDeleteV1ListingAlertsFeedsIdResponse200 $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/api/v1/listing-alerts/feeds/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => ApiDeleteV1ListingAlertsFeedsIdResponse200::class, 401 => ApiDeleteV1ListingAlertsFeedsIdResponse401::class, 403 => ApiDeleteV1ListingAlertsFeedsIdResponse403::class, 404 => ApiDeleteV1ListingAlertsFeedsIdResponse404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?ApiGetV1ListingAlertsFeedsIdQuery $query = null,
        ?Connector $connector = null,
    ): ApiGetV1ListingAlertsFeedsIdResponse200 {
        /** @var ApiGetV1ListingAlertsFeedsIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v1/listing-alerts/feeds/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => ApiGetV1ListingAlertsFeedsIdResponse200::class, 400 => ApiGetV1ListingAlertsFeedsIdResponse400::class, 401 => ApiGetV1ListingAlertsFeedsIdResponse401::class, 403 => ApiGetV1ListingAlertsFeedsIdResponse403::class, 404 => ApiGetV1ListingAlertsFeedsIdResponse404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
