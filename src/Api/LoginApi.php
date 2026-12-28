<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{
    UserManagementHTTPValidationError, UserManagementJWTTokenResponseSchema, UserManagementLoginRequestSchema
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LoginApi extends CasafariSDK
{
    public static function post(
        UserManagementLoginRequestSchema $body,
        ?Connector $connector = null,
    ): UserManagementJWTTokenResponseSchema {
        /** @var UserManagementJWTTokenResponseSchema $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/login',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => UserManagementJWTTokenResponseSchema::class, 422 => UserManagementHTTPValidationError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
