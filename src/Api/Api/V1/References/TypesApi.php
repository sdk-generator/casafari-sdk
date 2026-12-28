<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\References;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiTypesV1Array;
use \CasafariSDK\DTOs\Api\V1\References\Types\Get\{Response401, Response403};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TypesApi extends CasafariSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ApiTypesV1Array {
        /** @var ApiTypesV1Array $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v1/references/types',
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => ApiTypesV1Array::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
