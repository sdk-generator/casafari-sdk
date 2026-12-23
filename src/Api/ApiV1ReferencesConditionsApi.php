<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiGetV1ReferencesConditionsResponse200;
use \CasafariSDK\DTO\{ApiGetV1ReferencesConditionsResponse401, ApiGetV1ReferencesConditionsResponse403};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1ReferencesConditionsApi extends CasafariSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ApiGetV1ReferencesConditionsResponse200 {
        /** @var ApiGetV1ReferencesConditionsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v1/references/conditions',
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => ApiGetV1ReferencesConditionsResponse200::class, 401 => ApiGetV1ReferencesConditionsResponse401::class, 403 => ApiGetV1ReferencesConditionsResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
