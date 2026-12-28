<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\References\Locations;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{ApiLocationsTypeAheadFilterV1, ApiTypeAheadV1};
use \CasafariSDK\DTOs\Api\V1\References\Locations\Typeahead\Post\{Response401, Response403};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TypeaheadApi extends CasafariSDK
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
            responses: [200 => ApiTypeAheadV1::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
