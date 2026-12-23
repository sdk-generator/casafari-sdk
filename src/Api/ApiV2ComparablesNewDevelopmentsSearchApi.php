<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTO\{
    ApiPostV2ComparablesNewDevelopmentsSearchResponse400, ApiPostV2ComparablesNewDevelopmentsSearchResponse401,
    ApiPostV2ComparablesNewDevelopmentsSearchResponse403, ApiSearchNewDevelopmentComparablesRequestV2,
    ApiSearchNewDevelopmentComparablesResponseV2
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV2ComparablesNewDevelopmentsSearchApi extends CasafariSDK
{
    public static function post(
        ApiSearchNewDevelopmentComparablesRequestV2|null $body = null,
        ?Connector $connector = null,
    ): ApiSearchNewDevelopmentComparablesResponseV2 {
        /** @var ApiSearchNewDevelopmentComparablesResponseV2 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v2/comparables/new-developments/search',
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
            responses: [200 => ApiSearchNewDevelopmentComparablesResponseV2::class, 400 => ApiPostV2ComparablesNewDevelopmentsSearchResponse400::class, 401 => ApiPostV2ComparablesNewDevelopmentsSearchResponse401::class, 403 => ApiPostV2ComparablesNewDevelopmentsSearchResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
