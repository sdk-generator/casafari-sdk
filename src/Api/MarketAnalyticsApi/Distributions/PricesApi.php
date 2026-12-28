<?php
declare(strict_types=1);

namespace CasafariSDK\Api\MarketAnalyticsApi\Distributions;

use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\MarketAnalyticsApiPriceDistributionUnitResponseSchemaArray;
use \CasafariSDK\DTOs\{
    MarketAnalyticsApiErrorResponse, MarketAnalyticsApiHTTPValidationError,
    MarketAnalyticsApiPriceDistributionRequestSchema
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PricesApi extends CasafariSDK
{
    public static function post(
        MarketAnalyticsApiPriceDistributionRequestSchema $body,
        ?Connector $connector = null,
    ): MarketAnalyticsApiPriceDistributionUnitResponseSchemaArray|null {
        /** @var MarketAnalyticsApiPriceDistributionUnitResponseSchemaArray|null $result */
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
            responses: [200 => MarketAnalyticsApiPriceDistributionUnitResponseSchemaArray::class, 204 => null, 400 => MarketAnalyticsApiErrorResponse::class, 422 => MarketAnalyticsApiHTTPValidationError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
