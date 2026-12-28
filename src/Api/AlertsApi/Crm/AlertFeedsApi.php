<?php
declare(strict_types=1);

namespace CasafariSDK\Api\AlertsApi\Crm;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{AlertsApiCrmFeedListResponseSchema, AlertsApiHTTPValidationError};
use \CasafariSDK\Query\AlertsApi\Crm\AlertFeeds\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AlertFeedsApi extends CasafariSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): AlertsApiCrmFeedListResponseSchema {
        /** @var AlertsApiCrmFeedListResponseSchema $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/alerts-api/crm/alert-feeds',
            query: $query,
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => AlertsApiCrmFeedListResponseSchema::class, 422 => AlertsApiHTTPValidationError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
