<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\MarketAnalyticsApiPostDistributionsBedroomsResponse200;
use \CasafariSDK\DTOs\{
    MarketAnalyticsApiBedroomsDistributionRequestSchema, MarketAnalyticsApiErrorResponse,
    MarketAnalyticsApiHTTPValidationError
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MarketAnalyticsApiDistributionsBedroomsApi extends CasafariSDK
{
    public static function post(
        MarketAnalyticsApiBedroomsDistributionRequestSchema $body,
        ?Connector $connector = null,
    ): MarketAnalyticsApiPostDistributionsBedroomsResponse200|null {
        /** @var MarketAnalyticsApiPostDistributionsBedroomsResponse200|null $result */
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
            responses: [200 => MarketAnalyticsApiPostDistributionsBedroomsResponse200::class, 204 => null, 400 => MarketAnalyticsApiErrorResponse::class, 422 => MarketAnalyticsApiHTTPValidationError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
