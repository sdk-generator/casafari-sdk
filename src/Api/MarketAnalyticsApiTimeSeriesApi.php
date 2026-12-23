<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\MarketAnalyticsApiPostTimeSeriesResponse200;
use \CasafariSDK\DTOs\{
    MarketAnalyticsApiErrorResponse, MarketAnalyticsApiHTTPValidationError, MarketAnalyticsApiTimeSeriesRequestSchema
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MarketAnalyticsApiTimeSeriesApi extends CasafariSDK
{
    public static function post(
        MarketAnalyticsApiTimeSeriesRequestSchema $body,
        ?Connector $connector = null,
    ): MarketAnalyticsApiPostTimeSeriesResponse200|null {
        /** @var MarketAnalyticsApiPostTimeSeriesResponse200|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/market-analytics-api/time-series',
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
            responses: [200 => MarketAnalyticsApiPostTimeSeriesResponse200::class, 204 => null, 400 => MarketAnalyticsApiErrorResponse::class, 422 => MarketAnalyticsApiHTTPValidationError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
