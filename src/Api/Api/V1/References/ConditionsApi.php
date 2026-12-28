<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\References;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiConditionsV1Array;
use \CasafariSDK\DTOs\Api\V1\References\Conditions\Get\{Response401, Response403};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ConditionsApi extends CasafariSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ApiConditionsV1Array {
        /** @var ApiConditionsV1Array $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v1/references/conditions',
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => ApiConditionsV1Array::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
