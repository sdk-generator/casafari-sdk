<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiGetV1ReferencesAgentsResponse200;
use \CasafariSDK\DTOs\Api\V1\References\Agents\Get\{Response401, Response403};
use \CasafariSDK\Query\ApiGetV1ReferencesAgentsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1ReferencesAgentsApi extends CasafariSDK
{
    public static function get(
        ApiGetV1ReferencesAgentsQuery $query,
        ?Connector $connector = null,
    ): ApiGetV1ReferencesAgentsResponse200 {
        /** @var ApiGetV1ReferencesAgentsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v1/references/agents',
            query: $query,
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => ApiGetV1ReferencesAgentsResponse200::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
