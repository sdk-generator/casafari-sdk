<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\Valuation;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{ApiComparablesPricesRequestV1, ApiComparablesPricesV1};
use \CasafariSDK\DTOs\Api\V1\Valuation\ComparablesPrices\Post\{Response400, Response401, Response403};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ComparablesPricesApi extends CasafariSDK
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
            responses: [200 => ApiComparablesPricesV1::class, 400 => Response400::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
