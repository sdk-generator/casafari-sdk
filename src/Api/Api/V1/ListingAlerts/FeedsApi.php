<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\ListingAlerts;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiAlertsFeedV1Array;
use \CasafariSDK\Collections\Api\V1\ListingAlerts\Feeds\ById\Get\Response200 as GetResponse200;
use \CasafariSDK\DTOs\ApiAlertsFeedV1;
use \CasafariSDK\DTOs\Api\V1\ListingAlerts\Feeds\ById\Delete\{
    Response200, Response401 as DeleteResponse401, Response403 as DeleteResponse403, Response404
};
use \CasafariSDK\DTOs\Api\V1\ListingAlerts\Feeds\ById\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response403 as GetResponse403, Response404 as
    GetResponse404
};
use \CasafariSDK\DTOs\Api\V1\ListingAlerts\Feeds\Get\{Response401, Response403};
use \CasafariSDK\DTOs\Api\V1\ListingAlerts\Feeds\Post\{
    Response400, Response401 as PostResponse401, Response403 as PostResponse403
};
use \CasafariSDK\Query\Api\V1\ListingAlerts\Feeds\Get;
use \CasafariSDK\Query\Api\V1\ListingAlerts\Feeds\ById\Get as ByIdGet;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class FeedsApi extends CasafariSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ApiAlertsFeedV1Array {
        /** @var ApiAlertsFeedV1Array $result */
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
            responses: [200 => ApiAlertsFeedV1Array::class, 401 => Response401::class, 403 => Response403::class],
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
            responses: [201 => ApiAlertsFeedV1::class, 400 => Response400::class, 401 => PostResponse401::class, 403 => PostResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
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
            responses: [200 => Response200::class, 401 => DeleteResponse401::class, 403 => DeleteResponse403::class, 404 => Response404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): GetResponse200 {
        /** @var GetResponse200 $result */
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
            responses: [200 => GetResponse200::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 403 => GetResponse403::class, 404 => GetResponse404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
