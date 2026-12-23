<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTO\{
    ApiLocationsTypeAheadFilterV1, ApiPostV1ReferencesLocationsTypeaheadResponse401,
    ApiPostV1ReferencesLocationsTypeaheadResponse403, ApiTypeAheadV1
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1ReferencesLocationsTypeaheadApi extends CasafariSDK
{
    public static function post(
        ApiLocationsTypeAheadFilterV1|null $body = null,
        ?Connector $connector = null,
    ): ApiTypeAheadV1 {
        /** @var ApiTypeAheadV1 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v1/references/locations/typeahead',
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
            responses: [200 => ApiTypeAheadV1::class, 401 => ApiPostV1ReferencesLocationsTypeaheadResponse401::class, 403 => ApiPostV1ReferencesLocationsTypeaheadResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
