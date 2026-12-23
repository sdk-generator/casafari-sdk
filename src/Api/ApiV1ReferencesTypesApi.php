<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiGetV1ReferencesTypesResponse200;
use \CasafariSDK\DTO\{ApiGetV1ReferencesTypesResponse401, ApiGetV1ReferencesTypesResponse403};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1ReferencesTypesApi extends CasafariSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ApiGetV1ReferencesTypesResponse200 {
        /** @var ApiGetV1ReferencesTypesResponse200 $result */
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
            responses: [200 => ApiGetV1ReferencesTypesResponse200::class, 401 => ApiGetV1ReferencesTypesResponse401::class, 403 => ApiGetV1ReferencesTypesResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
