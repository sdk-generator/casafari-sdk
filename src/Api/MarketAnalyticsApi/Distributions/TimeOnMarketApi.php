<?php
declare(strict_types=1);

namespace CasafariSDK\Api\MarketAnalyticsApi\Distributions;

use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\MarketAnalyticsApiTimeOnMarketDistributionUnitResponseSchemaArray;
use \CasafariSDK\DTOs\{
    MarketAnalyticsApiErrorResponse, MarketAnalyticsApiHTTPValidationError,
    MarketAnalyticsApiTimeOnMarketDistributionRequestSchema
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TimeOnMarketApi extends CasafariSDK
{
    public static function post(
        MarketAnalyticsApiTimeOnMarketDistributionRequestSchema $body,
        ?Connector $connector = null,
    ): MarketAnalyticsApiTimeOnMarketDistributionUnitResponseSchemaArray|null {
        /** @var MarketAnalyticsApiTimeOnMarketDistributionUnitResponseSchemaArray|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/market-analytics-api/distributions/time-on-market',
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
            responses: [200 => MarketAnalyticsApiTimeOnMarketDistributionUnitResponseSchemaArray::class, 204 => null, 400 => MarketAnalyticsApiErrorResponse::class, 422 => MarketAnalyticsApiHTTPValidationError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
