<?php
declare(strict_types=1);

namespace CasafariSDK\Api\MarketAnalyticsApi;

use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\MarketAnalyticsApiTimeSeriesUnitResponseSchemaArray;
use \CasafariSDK\DTOs\{
    MarketAnalyticsApiErrorResponse, MarketAnalyticsApiHTTPValidationError, MarketAnalyticsApiTimeSeriesRequestSchema
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TimeSeriesApi extends CasafariSDK
{
    public static function post(
        MarketAnalyticsApiTimeSeriesRequestSchema $body,
        ?Connector $connector = null,
    ): MarketAnalyticsApiTimeSeriesUnitResponseSchemaArray|null {
        /** @var MarketAnalyticsApiTimeSeriesUnitResponseSchemaArray|null $result */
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
            responses: [200 => MarketAnalyticsApiTimeSeriesUnitResponseSchemaArray::class, 204 => null, 400 => MarketAnalyticsApiErrorResponse::class, 422 => MarketAnalyticsApiHTTPValidationError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
