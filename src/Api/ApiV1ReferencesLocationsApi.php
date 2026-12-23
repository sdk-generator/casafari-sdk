<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTO\{
    ApiGetLocationsV1, ApiLocationsV1, ApiPostV1ReferencesLocationsResponse401, ApiPostV1ReferencesLocationsResponse403
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1ReferencesLocationsApi extends CasafariSDK
{
    public static function post(
        ApiGetLocationsV1|null $body = null,
        ?Connector $connector = null,
    ): ApiLocationsV1 {
        /** @var ApiLocationsV1 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v1/references/locations',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => ApiLocationsV1::class, 401 => ApiPostV1ReferencesLocationsResponse401::class, 403 => ApiPostV1ReferencesLocationsResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
