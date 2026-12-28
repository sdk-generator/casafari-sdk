<?php
declare(strict_types=1);

namespace CasafariSDK\Api\AlertsApi\Crm;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{
    AlertsApiErrorDetailSchema, AlertsApiHTTPValidationError, AlertsApiSetWebhookRequestSchema,
    AlertsApiSetWebhookResponseSchema
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class WebhookApi extends CasafariSDK
{
    public static function put(
        AlertsApiSetWebhookRequestSchema $body,
        ?Connector $connector = null,
    ): AlertsApiSetWebhookResponseSchema {
        /** @var AlertsApiSetWebhookResponseSchema $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/alerts-api/crm/webhook',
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
            responses: [200 => AlertsApiSetWebhookResponseSchema::class, 400 => AlertsApiErrorDetailSchema::class, 422 => AlertsApiHTTPValidationError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
