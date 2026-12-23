<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiGetV1ReferencesAgenciesResponse200;
use \CasafariSDK\DTO\{ApiGetV1ReferencesAgenciesResponse401, ApiGetV1ReferencesAgenciesResponse403};
use \CasafariSDK\Query\ApiGetV1ReferencesAgenciesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1ReferencesAgenciesApi extends CasafariSDK
{
    public static function get(
        ApiGetV1ReferencesAgenciesQuery $query,
        ?Connector $connector = null,
    ): ApiGetV1ReferencesAgenciesResponse200 {
        /** @var ApiGetV1ReferencesAgenciesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v1/references/agencies',
            query: $query,
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => ApiGetV1ReferencesAgenciesResponse200::class, 401 => ApiGetV1ReferencesAgenciesResponse401::class, 403 => ApiGetV1ReferencesAgenciesResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
