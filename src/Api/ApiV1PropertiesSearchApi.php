<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\{ApiGetV1PropertiesSearchPropertyIdResponse200, ApiPostV1PropertiesSearchResponse200};
use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV1;
use \CasafariSDK\DTOs\Api\V1\Properties\Search\ByPropertyId\Get\{
    Response401 as Response4012, Response403 as Response4032, Response404
};
use \CasafariSDK\DTOs\Api\V1\Properties\Search\Post\{Response400, Response401, Response403};
use \CasafariSDK\Query\{ApiGetV1PropertiesSearchPropertyIdQuery, ApiPostV1PropertiesSearchQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ApiV1PropertiesSearchApi extends CasafariSDK
{
    public static function post(
        ApiPropertiesSearchRequestV1|null $body = null,
        ?ApiPostV1PropertiesSearchQuery $query = null,
        ?Connector $connector = null,
    ): ApiPostV1PropertiesSearchResponse200 {
        /** @var ApiPostV1PropertiesSearchResponse200 $result */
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
            responses: [200 => ApiPostV1PropertiesSearchResponse200::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByPropertyId(
        string $property_id,
        ?ApiGetV1PropertiesSearchPropertyIdQuery $query = null,
        ?Connector $connector = null,
    ): ApiGetV1PropertiesSearchPropertyIdResponse200 {
        /** @var ApiGetV1PropertiesSearchPropertyIdResponse200 $result */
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
            responses: [200 => ApiGetV1PropertiesSearchPropertyIdResponse200::class, 401 => Response4012::class, 403 => Response4032::class, 404 => Response404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
