<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{
    AlertsApiCreateAlertFeedRequestSchema, AlertsApiErrorDetailSchema, AlertsApiFeedDetailResponseSchema,
    AlertsApiFeedListResponseSchema, AlertsApiHTTPValidationError, AlertsApiSuccessResponseSchema
};
use \CasafariSDK\Query\CursorLimitQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class AlertsApiFeedsApi extends CasafariSDK
{
    public static function get(
        ?CursorLimitQuery $query = null,
        ?Connector $connector = null,
    ): AlertsApiFeedListResponseSchema {
        /** @var AlertsApiFeedListResponseSchema $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/alerts-api/feeds',
            query: $query,
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => AlertsApiFeedListResponseSchema::class, 422 => AlertsApiHTTPValidationError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        AlertsApiCreateAlertFeedRequestSchema $body,
        ?Connector $connector = null,
    ): AlertsApiFeedDetailResponseSchema {
        /** @var AlertsApiFeedDetailResponseSchema $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/alerts-api/feeds',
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
            responses: [200 => AlertsApiFeedDetailResponseSchema::class, 409 => AlertsApiErrorDetailSchema::class, 422 => AlertsApiHTTPValidationError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByFeedId(
        int $feed_id,
        ?Connector $connector = null,
    ): AlertsApiSuccessResponseSchema {
        /** @var AlertsApiSuccessResponseSchema $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/alerts-api/feeds/{feed_id}',
            path: new UriParams(['feed_id' => $feed_id]),
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => AlertsApiSuccessResponseSchema::class, 404 => AlertsApiErrorDetailSchema::class, 422 => AlertsApiHTTPValidationError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByFeedId(
        int $feed_id,
        ?Connector $connector = null,
    ): AlertsApiFeedDetailResponseSchema {
        /** @var AlertsApiFeedDetailResponseSchema $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/alerts-api/feeds/{feed_id}',
            path: new UriParams(['feed_id' => $feed_id]),
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => AlertsApiFeedDetailResponseSchema::class, 404 => AlertsApiErrorDetailSchema::class, 422 => AlertsApiHTTPValidationError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByFeedId(
        int $feed_id,
        AlertsApiCreateAlertFeedRequestSchema $body,
        ?Connector $connector = null,
    ): AlertsApiFeedDetailResponseSchema {
        /** @var AlertsApiFeedDetailResponseSchema $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/alerts-api/feeds/{feed_id}',
            path: new UriParams(['feed_id' => $feed_id]),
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
            responses: [200 => AlertsApiFeedDetailResponseSchema::class, 404 => AlertsApiErrorDetailSchema::class, 422 => AlertsApiHTTPValidationError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
