<?php
declare(strict_types=1);

namespace CasafariSDK\Api\MarketAnalyticsApi\Distributions;

use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\MarketAnalyticsApiBedroomsDistributionUnitResponseSchemaArray;
use \CasafariSDK\DTOs\{
    MarketAnalyticsApiBedroomsDistributionRequestSchema, MarketAnalyticsApiErrorResponse,
    MarketAnalyticsApiHTTPValidationError
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BedroomsApi extends CasafariSDK
{
    public static function post(
        MarketAnalyticsApiBedroomsDistributionRequestSchema $body,
        ?Connector $connector = null,
    ): MarketAnalyticsApiBedroomsDistributionUnitResponseSchemaArray|null {
        /** @var MarketAnalyticsApiBedroomsDistributionUnitResponseSchemaArray|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/market-analytics-api/distributions/bedrooms',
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
            responses: [200 => MarketAnalyticsApiBedroomsDistributionUnitResponseSchemaArray::class, 204 => null, 400 => MarketAnalyticsApiErrorResponse::class, 422 => MarketAnalyticsApiHTTPValidationError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
