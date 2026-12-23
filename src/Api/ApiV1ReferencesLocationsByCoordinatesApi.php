<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTO\{
    ApiGetV1ReferencesLocationsByCoordinatesResponse401, ApiGetV1ReferencesLocationsByCoordinatesResponse403,
    ApiReferenceLocationV1
};
use \CasafariSDK\Query\ApiGetV1ReferencesLocationsByCoordinatesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1ReferencesLocationsByCoordinatesApi extends CasafariSDK
{
    public static function get(
        ApiGetV1ReferencesLocationsByCoordinatesQuery $query,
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
            responses: [200 => ApiReferenceLocationV1::class, 401 => ApiGetV1ReferencesLocationsByCoordinatesResponse401::class, 403 => ApiGetV1ReferencesLocationsByCoordinatesResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
