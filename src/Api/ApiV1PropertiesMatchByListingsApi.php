<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTO\{
    ApiPostV1PropertiesMatchByListingsResponse401, ApiPostV1PropertiesMatchByListingsResponse403,
    ApiPropertiesSearchByListingIDsRequestV1, ApiPropertiesSearchByListingIDsResponseV1
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1PropertiesMatchByListingsApi extends CasafariSDK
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
            responses: [200 => ApiPropertiesSearchByListingIDsResponseV1::class, 401 => ApiPostV1PropertiesMatchByListingsResponse401::class, 403 => ApiPostV1PropertiesMatchByListingsResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
