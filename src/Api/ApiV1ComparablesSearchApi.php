<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTO\{
    ApiPostV1ComparablesSearchResponse400, ApiPostV1ComparablesSearchResponse401, ApiPostV1ComparablesSearchResponse403,
    ApiSearchComparablesRequestV1, ApiSearchComparablesResponseV1
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1ComparablesSearchApi extends CasafariSDK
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
            responses: [200 => ApiSearchComparablesResponseV1::class, 400 => ApiPostV1ComparablesSearchResponse400::class, 401 => ApiPostV1ComparablesSearchResponse401::class, 403 => ApiPostV1ComparablesSearchResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
