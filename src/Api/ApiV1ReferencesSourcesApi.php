<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiGetV1ReferencesSourcesResponse200;
use \CasafariSDK\DTO\{ApiGetV1ReferencesSourcesResponse401, ApiGetV1ReferencesSourcesResponse403};
use \CasafariSDK\Query\ApiGetV1ReferencesSourcesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1ReferencesSourcesApi extends CasafariSDK
{
    public static function get(
        ApiGetV1ReferencesSourcesQuery $query,
        ?Connector $connector = null,
    ): ApiGetV1ReferencesSourcesResponse200 {
        /** @var ApiGetV1ReferencesSourcesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v1/references/sources',
            query: $query,
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => ApiGetV1ReferencesSourcesResponse200::class, 401 => ApiGetV1ReferencesSourcesResponse401::class, 403 => ApiGetV1ReferencesSourcesResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
