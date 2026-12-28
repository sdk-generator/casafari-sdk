<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\Properties;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{ApiPropertiesSearchByListingIDsRequestV1, ApiPropertiesSearchByListingIDsResponseV1};
use \CasafariSDK\DTOs\Api\V1\Properties\MatchByListings\Post\{Response401, Response403};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MatchByListingsApi extends CasafariSDK
{
    public static function post(
        ApiPropertiesSearchByListingIDsRequestV1|null $body = null,
        ?Connector $connector = null,
    ): ApiPropertiesSearchByListingIDsResponseV1 {
        /** @var ApiPropertiesSearchByListingIDsResponseV1 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v1/properties/match-by-listings',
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
            responses: [200 => ApiPropertiesSearchByListingIDsResponseV1::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
