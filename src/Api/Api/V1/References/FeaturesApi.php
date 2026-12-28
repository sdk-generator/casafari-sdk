<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\References;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiFeaturesV1Array;
use \CasafariSDK\DTOs\Api\V1\References\Features\Get\{Response401, Response403};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FeaturesApi extends CasafariSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ApiFeaturesV1Array {
        /** @var ApiFeaturesV1Array $result */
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
            responses: [200 => ApiFeaturesV1Array::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
