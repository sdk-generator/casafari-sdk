<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\{ApiGetV1ListingAlertsFeedsIdResponse200, ApiGetV1ListingAlertsFeedsResponse200};
use \CasafariSDK\DTOs\ApiAlertsFeedV1;
use \CasafariSDK\DTOs\Api\V1\ListingAlerts\Feeds\ById\Delete\{
    Response200, Response401 as Response4013, Response403 as Response4033, Response404
};
use \CasafariSDK\DTOs\Api\V1\ListingAlerts\Feeds\ById\Get\{
    Response400 as Response4002, Response401 as Response4014, Response403 as Response4034, Response404 as Response4042
};
use \CasafariSDK\DTOs\Api\V1\ListingAlerts\Feeds\Get\{Response401, Response403};
use \CasafariSDK\DTOs\Api\V1\ListingAlerts\Feeds\Post\{
    Response400, Response401 as Response4012, Response403 as Response4032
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
            responses: [200 => ApiGetV1ListingAlertsFeedsResponse200::class, 401 => Response401::class, 403 => Response403::class],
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
            responses: [201 => ApiAlertsFeedV1::class, 400 => Response400::class, 401 => Response4012::class, 403 => Response4032::class],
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
            responses: [200 => Response200::class, 401 => Response4013::class, 403 => Response4033::class, 404 => Response404::class],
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
            responses: [200 => ApiGetV1ListingAlertsFeedsIdResponse200::class, 400 => Response4002::class, 401 => Response4014::class, 403 => Response4034::class, 404 => Response4042::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
