<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\ListingAlerts\Feeds\ById;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\ApiAlertsFeedV1;
use \CasafariSDK\DTOs\Api\V1\ListingAlerts\Feeds\ById\Update\Put\{Response401, Response403, Response404};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UpdateApi extends CasafariSDK
{
    public static function putById(
        string $id,
        ApiAlertsFeedV1|null $body = null,
        ?Connector $connector = null,
    ): ApiAlertsFeedV1 {
        /** @var ApiAlertsFeedV1 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/api/v1/listing-alerts/feeds/{id}/update',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => ApiAlertsFeedV1::class, 401 => Response401::class, 403 => Response403::class, 404 => Response404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
