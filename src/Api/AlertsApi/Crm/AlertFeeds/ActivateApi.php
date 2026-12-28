<?php
declare(strict_types=1);

namespace CasafariSDK\Api\AlertsApi\Crm\AlertFeeds;

use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{
    AlertsApiCrmFeedIdsRequestSchema, AlertsApiCrmFeedsNotFoundSchema, AlertsApiErrorDetailSchema,
    AlertsApiHTTPValidationError
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ActivateApi extends CasafariSDK
{
    public static function post(
        AlertsApiCrmFeedIdsRequestSchema $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/alerts-api/crm/alert-feeds/activate',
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
            responses: [204 => null, 404 => AlertsApiCrmFeedsNotFoundSchema::class, 409 => AlertsApiErrorDetailSchema::class, 422 => AlertsApiHTTPValidationError::class],
            connector: self::connection($connector),
        );
    }
}
