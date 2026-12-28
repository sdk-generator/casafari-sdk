<?php
declare(strict_types=1);

namespace CasafariSDK\Api\AlertsApi\Crm\Webhook;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{
    AlertsApiHTTPValidationError, AlertsApiRotateSecretRequestSchema, AlertsApiRotateSecretResponseSchema
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RotateSecretApi extends CasafariSDK
{
    public static function post(
        AlertsApiRotateSecretRequestSchema $body,
        ?Connector $connector = null,
    ): AlertsApiRotateSecretResponseSchema {
        /** @var AlertsApiRotateSecretResponseSchema $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/alerts-api/crm/webhook/rotate-secret',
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
            responses: [200 => AlertsApiRotateSecretResponseSchema::class, 422 => AlertsApiHTTPValidationError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
