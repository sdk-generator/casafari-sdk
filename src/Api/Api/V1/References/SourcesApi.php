<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\References;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiSourcesV1Array;
use \CasafariSDK\DTOs\Api\V1\References\Sources\Get\{Response401, Response403};
use \CasafariSDK\Query\Api\V1\References\Sources\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SourcesApi extends CasafariSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ApiSourcesV1Array {
        /** @var ApiSourcesV1Array $result */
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
            responses: [200 => ApiSourcesV1Array::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
