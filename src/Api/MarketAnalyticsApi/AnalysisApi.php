<?php
declare(strict_types=1);

namespace CasafariSDK\Api\MarketAnalyticsApi;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{
    MarketAnalyticsApiAnalysisRequest, MarketAnalyticsApiAnalysisResponse, MarketAnalyticsApiErrorResponse,
    MarketAnalyticsApiHTTPValidationError
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AnalysisApi extends CasafariSDK
{
    public static function post(
        MarketAnalyticsApiAnalysisRequest $body,
        ?Connector $connector = null,
    ): MarketAnalyticsApiAnalysisResponse {
        /** @var MarketAnalyticsApiAnalysisResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/market-analytics-api/analysis',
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
            responses: [200 => MarketAnalyticsApiAnalysisResponse::class, 400 => MarketAnalyticsApiErrorResponse::class, 404 => MarketAnalyticsApiErrorResponse::class, 422 => MarketAnalyticsApiHTTPValidationError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
