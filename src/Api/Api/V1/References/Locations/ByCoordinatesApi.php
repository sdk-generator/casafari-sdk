<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\References\Locations;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\ApiReferenceLocationV1;
use \CasafariSDK\DTOs\Api\V1\References\Locations\ByCoordinates\Get\{Response401, Response403};
use \CasafariSDK\Query\Api\V1\References\Locations\ByCoordinates\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ByCoordinatesApi extends CasafariSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ApiReferenceLocationV1 {
        /** @var ApiReferenceLocationV1 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v1/references/locations/by-coordinates',
            query: $query,
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => ApiReferenceLocationV1::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
