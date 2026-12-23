<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\MarketAnalyticsApiPostDistributionsTimeOnMarketResponse200;
use \CasafariSDK\DTOs\{
    MarketAnalyticsApiErrorResponse, MarketAnalyticsApiHTTPValidationError,
    MarketAnalyticsApiTimeOnMarketDistributionRequestSchema
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MarketAnalyticsApiDistributionsTimeOnMarketApi extends CasafariSDK
{
    public static function post(
        MarketAnalyticsApiTimeOnMarketDistributionRequestSchema $body,
        ?Connector $connector = null,
    ): MarketAnalyticsApiPostDistributionsTimeOnMarketResponse200|null {
        /** @var MarketAnalyticsApiPostDistributionsTimeOnMarketResponse200|null $result */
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
            responses: [200 => MarketAnalyticsApiPostDistributionsTimeOnMarketResponse200::class, 204 => null, 400 => MarketAnalyticsApiErrorResponse::class, 422 => MarketAnalyticsApiHTTPValidationError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
