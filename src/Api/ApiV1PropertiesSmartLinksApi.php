<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTO\{
    ApiCreateSmartLinkRequestV1, ApiCreateSmartLinkResponseV1, ApiPostV1PropertiesSmartLinksResponse401,
    ApiPostV1PropertiesSmartLinksResponse403
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV1PropertiesSmartLinksApi extends CasafariSDK
{
    public static function post(
        ApiCreateSmartLinkRequestV1|null $body = null,
        ?Connector $connector = null,
    ): ApiCreateSmartLinkResponseV1 {
        /** @var ApiCreateSmartLinkResponseV1 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v1/properties/smart-links',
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
            responses: [200 => ApiCreateSmartLinkResponseV1::class, 401 => ApiPostV1PropertiesSmartLinksResponse401::class, 403 => ApiPostV1PropertiesSmartLinksResponse403::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
