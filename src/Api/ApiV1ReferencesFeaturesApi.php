<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiGetV1ReferencesFeaturesResponse200;
use \CasafariSDK\DTOs\Api\V1\References\Features\Get\{Response401, Response403};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1ReferencesFeaturesApi extends CasafariSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ApiGetV1ReferencesFeaturesResponse200 {
        /** @var ApiGetV1ReferencesFeaturesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v1/references/features',
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => ApiGetV1ReferencesFeaturesResponse200::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
