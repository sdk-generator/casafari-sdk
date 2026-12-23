<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\MarketAnalyticsApiPostDistributionsPricesResponse200;
use \CasafariSDK\DTOs\{
    MarketAnalyticsApiErrorResponse, MarketAnalyticsApiHTTPValidationError,
    MarketAnalyticsApiPriceDistributionRequestSchema
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MarketAnalyticsApiDistributionsPricesApi extends CasafariSDK
{
    public static function post(
        MarketAnalyticsApiPriceDistributionRequestSchema $body,
        ?Connector $connector = null,
    ): MarketAnalyticsApiPostDistributionsPricesResponse200|null {
        /** @var MarketAnalyticsApiPostDistributionsPricesResponse200|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/market-analytics-api/distributions/prices',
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
            responses: [200 => MarketAnalyticsApiPostDistributionsPricesResponse200::class, 204 => null, 400 => MarketAnalyticsApiErrorResponse::class, 422 => MarketAnalyticsApiHTTPValidationError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
