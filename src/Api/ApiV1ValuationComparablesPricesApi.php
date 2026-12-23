<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTO\{
    ApiComparablesPricesRequestV1, ApiComparablesPricesV1, ApiPostV1ValuationComparablesPricesResponse400,
    ApiPostV1ValuationComparablesPricesResponse401, ApiPostV1ValuationComparablesPricesResponse403
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1ValuationComparablesPricesApi extends CasafariSDK
{
    public static function post(
        ApiComparablesPricesRequestV1|null $body = null,
        ?Connector $connector = null,
    ): ApiComparablesPricesV1 {
        /** @var ApiComparablesPricesV1 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v1/valuation/comparables-prices',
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
            responses: [200 => ApiComparablesPricesV1::class, 400 => ApiPostV1ValuationComparablesPricesResponse400::class, 401 => ApiPostV1ValuationComparablesPricesResponse401::class, 403 => ApiPostV1ValuationComparablesPricesResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
