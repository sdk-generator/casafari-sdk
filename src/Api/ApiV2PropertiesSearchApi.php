<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiPostV2PropertiesSearchResponse200;
use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV2;
use \CasafariSDK\DTOs\Api\V2\Properties\Search\Post\{Response400, Response401, Response403};
use \CasafariSDK\Query\ApiPostV2PropertiesSearchQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV2PropertiesSearchApi extends CasafariSDK
{
    public static function post(
        ApiPropertiesSearchRequestV2|null $body = null,
        ?ApiPostV2PropertiesSearchQuery $query = null,
        ?Connector $connector = null,
    ): ApiPostV2PropertiesSearchResponse200 {
        /** @var ApiPostV2PropertiesSearchResponse200 $result */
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
            responses: [200 => ApiPostV2PropertiesSearchResponse200::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
