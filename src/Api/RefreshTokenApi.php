<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\UserManagementJWTRefreshTokenResponseSchema;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RefreshTokenApi extends CasafariSDK
{
    public static function get(
        ?Connector $connector = null,
    ): UserManagementJWTRefreshTokenResponseSchema {
        return self::call(
            method: Methods::GET,
            uri: '/refresh-token',
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
            ],
            responses: [200 => UserManagementJWTRefreshTokenResponseSchema::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
