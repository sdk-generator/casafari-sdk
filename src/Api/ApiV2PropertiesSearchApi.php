<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\Collections\ApiPostV2PropertiesSearchResponse200;
use \CasafariSDK\DTO\{
    ApiPostV2PropertiesSearchResponse400, ApiPostV2PropertiesSearchResponse401, ApiPostV2PropertiesSearchResponse403,
    ApiPropertiesSearchRequestV2
};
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
            responses: [200 => ApiPostV2PropertiesSearchResponse200::class, 400 => ApiPostV2PropertiesSearchResponse400::class, 401 => ApiPostV2PropertiesSearchResponse401::class, 403 => ApiPostV2PropertiesSearchResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
