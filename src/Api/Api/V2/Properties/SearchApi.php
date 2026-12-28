<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V2\Properties;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiPropertiesSearchResponseV2Array;
use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV2;
use \CasafariSDK\DTOs\Api\V2\Properties\Search\Post\{Response400, Response401, Response403};
use \CasafariSDK\Query\Api\V2\Properties\Search\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SearchApi extends CasafariSDK
{
    public static function post(
        ApiPropertiesSearchRequestV2|null $body = null,
        ?Post $query = null,
        ?Connector $connector = null,
    ): ApiPropertiesSearchResponseV2Array {
        /** @var ApiPropertiesSearchResponseV2Array $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v2/properties/search',
            query: $query,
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
            responses: [200 => ApiPropertiesSearchResponseV2Array::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
