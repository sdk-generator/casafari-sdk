<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V1\References;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{ApiZipCodeBoundaryFilterV1, ApiZipCodeBoundaryV1};
use \CasafariSDK\DTOs\Api\V1\References\ZipcodeBoundary\Post\{Response401, Response403};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ZipcodeBoundaryApi extends CasafariSDK
{
    public static function post(
        ApiZipCodeBoundaryFilterV1|null $body = null,
        ?Connector $connector = null,
    ): ApiZipCodeBoundaryV1 {
        /** @var ApiZipCodeBoundaryV1 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v1/references/zipcode-boundary',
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
            responses: [200 => ApiZipCodeBoundaryV1::class, 401 => Response401::class, 403 => Response403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
