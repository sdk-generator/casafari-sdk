<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\Properties;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\Api\V1\Properties\Search\ByPropertyId\Get\Response200 as GetResponse200;
use \CasafariSDK\Collections\Api\V1\Properties\Search\Post\Response200;
use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV1;
use \CasafariSDK\DTOs\Api\V1\Properties\Search\ByPropertyId\Get\{
    Response401 as GetResponse401, Response403 as GetResponse403, Response404
};
use \CasafariSDK\DTOs\Api\V1\Properties\Search\Post\{Response400, Response401, Response403};
use \CasafariSDK\Query\Api\V1\Properties\Search\Post;
use \CasafariSDK\Query\Api\V1\Properties\Search\ByPropertyId\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SearchApi extends CasafariSDK
{
    public static function post(
        ApiPropertiesSearchRequestV1|null $body = null,
        ?Post $query = null,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v1/properties/search',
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
            responses: [200 => Response200::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByPropertyId(
        string $property_id,
        ?Get $query = null,
        ?Connector $connector = null,
    ): GetResponse200 {
        /** @var GetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v1/properties/search/{property_id}',
            path: new UriParams(['property_id' => $property_id]),
            query: $query,
            requirements: [
                [
                    'HTTPBearer' => [],
                ],
                [
                    'OAuth2ClientCredentials' => [],
                ],
            ],
            responses: [200 => GetResponse200::class, 401 => GetResponse401::class, 403 => GetResponse403::class, 404 => Response404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
