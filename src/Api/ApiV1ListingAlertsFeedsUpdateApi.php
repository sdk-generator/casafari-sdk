<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTO\{
    ApiAlertsFeedV1, ApiPutV1ListingAlertsFeedsIdUpdateResponse401, ApiPutV1ListingAlertsFeedsIdUpdateResponse403,
    ApiPutV1ListingAlertsFeedsIdUpdateResponse404
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ApiV1ListingAlertsFeedsUpdateApi extends CasafariSDK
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
            responses: [200 => ApiAlertsFeedV1::class, 401 => ApiPutV1ListingAlertsFeedsIdUpdateResponse401::class, 403 => ApiPutV1ListingAlertsFeedsIdUpdateResponse403::class, 404 => ApiPutV1ListingAlertsFeedsIdUpdateResponse404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
