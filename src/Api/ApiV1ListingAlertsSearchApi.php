<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiPostV1ListingAlertsSearchResponse200;
use \CasafariSDK\DTOs\ApiAlertsSearchFilterV1;
use \CasafariSDK\DTOs\Api\V1\ListingAlerts\Search\Post\{Response400, Response401, Response403};
use \CasafariSDK\Query\ApiPostV1ListingAlertsSearchQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1ListingAlertsSearchApi extends CasafariSDK
{
    public static function post(
        ApiAlertsSearchFilterV1|null $body = null,
        ?ApiPostV1ListingAlertsSearchQuery $query = null,
        ?Connector $connector = null,
    ): ApiPostV1ListingAlertsSearchResponse200 {
        /** @var ApiPostV1ListingAlertsSearchResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v1/listing-alerts/search',
            query: $query,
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
            responses: [200 => ApiPostV1ListingAlertsSearchResponse200::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
