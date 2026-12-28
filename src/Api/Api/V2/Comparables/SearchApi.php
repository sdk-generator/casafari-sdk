<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V2\Comparables;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{ApiSearchComparablesRequestV2, ApiSearchComparablesResponseV2};
use \CasafariSDK\DTOs\Api\V2\Comparables\Search\Post\{Response400, Response401, Response403};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SearchApi extends CasafariSDK
{
    public static function post(
        ApiSearchComparablesRequestV2|null $body = null,
        ?Connector $connector = null,
    ): ApiSearchComparablesResponseV2 {
        /** @var ApiSearchComparablesResponseV2 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v2/comparables/search',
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
            responses: [200 => ApiSearchComparablesResponseV2::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
