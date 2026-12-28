<?php
declare(strict_types=1);

namespace CasafariSDK\Api\MarketAnalyticsApi\Distributions;

use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{
    MarketAnalyticsApiErrorResponse, MarketAnalyticsApiHTTPValidationError,
    MarketAnalyticsApiPropertiesDistributionRequestSchema, MarketAnalyticsApiPropertiesDistributionResponseSchema
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PropertiesApi extends CasafariSDK
{
    public static function post(
        MarketAnalyticsApiPropertiesDistributionRequestSchema $body,
        ?Connector $connector = null,
    ): MarketAnalyticsApiPropertiesDistributionResponseSchema|null {
        /** @var MarketAnalyticsApiPropertiesDistributionResponseSchema|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/market-analytics-api/distributions/properties',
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
            responses: [200 => MarketAnalyticsApiPropertiesDistributionResponseSchema::class, 204 => null, 400 => MarketAnalyticsApiErrorResponse::class, 422 => MarketAnalyticsApiHTTPValidationError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
