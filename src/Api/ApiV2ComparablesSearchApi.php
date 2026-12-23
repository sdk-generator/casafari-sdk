<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTO\{
    ApiPostV2ComparablesSearchResponse400, ApiPostV2ComparablesSearchResponse401, ApiPostV2ComparablesSearchResponse403,
    ApiSearchComparablesRequestV2, ApiSearchComparablesResponseV2
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV2ComparablesSearchApi extends CasafariSDK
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
            responses: [200 => ApiSearchComparablesResponseV2::class, 400 => ApiPostV2ComparablesSearchResponse400::class, 401 => ApiPostV2ComparablesSearchResponse401::class, 403 => ApiPostV2ComparablesSearchResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
