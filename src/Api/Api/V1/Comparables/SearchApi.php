<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\Comparables;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{ApiSearchComparablesRequestV1, ApiSearchComparablesResponseV1};
use \CasafariSDK\DTOs\Api\V1\Comparables\Search\Post\{Response400, Response401, Response403};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SearchApi extends CasafariSDK
{
    public static function post(
        ApiSearchComparablesRequestV1|null $body = null,
        ?Connector $connector = null,
    ): ApiSearchComparablesResponseV1 {
        /** @var ApiSearchComparablesResponseV1 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v1/comparables/search',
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
            responses: [200 => ApiSearchComparablesResponseV1::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
