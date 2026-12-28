<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\References;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiAgentsV1Array;
use \CasafariSDK\DTOs\Api\V1\References\Agents\Get\{Response401, Response403};
use \CasafariSDK\Query\Api\V1\References\Agents\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AgentsApi extends CasafariSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ApiAgentsV1Array {
        /** @var ApiAgentsV1Array $result */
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
            responses: [200 => ApiAgentsV1Array::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
