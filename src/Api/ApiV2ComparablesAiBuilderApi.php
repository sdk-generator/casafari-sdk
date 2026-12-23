<?php
declare(strict_types=1);

namespace CasafariSDK\Api;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTO\{
    ApiAIBuilderRequestV2, ApiAIBuilderResponseV2, ApiPostV2ComparablesAiBuilderResponse401,
    ApiPostV2ComparablesAiBuilderResponse403, ApiPostV2ComparablesAiBuilderResponse404
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV2ComparablesAiBuilderApi extends CasafariSDK
{
    public static function post(
        ApiAIBuilderRequestV2|null $body = null,
        ?Connector $connector = null,
    ): ApiAIBuilderResponseV2 {
        /** @var ApiAIBuilderResponseV2 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/api/v2/comparables/ai-builder',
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
            responses: [200 => ApiAIBuilderResponseV2::class, 401 => ApiPostV2ComparablesAiBuilderResponse401::class, 403 => ApiPostV2ComparablesAiBuilderResponse403::class, 404 => ApiPostV2ComparablesAiBuilderResponse404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
