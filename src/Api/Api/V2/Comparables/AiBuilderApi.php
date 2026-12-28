<?php
declare(strict_types=1);

namespace CasafariSDK\Api\Api\V2\Comparables;

use \UnexpectedValueException;
use \CasafariSDK\CasafariSDK;
use \CasafariSDK\DTOs\{ApiAIBuilderRequestV2, ApiAIBuilderResponseV2};
use \CasafariSDK\DTOs\Api\V2\Comparables\AiBuilder\Post\{Response401, Response403, Response404};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AiBuilderApi extends CasafariSDK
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
            responses: [200 => ApiAIBuilderResponseV2::class, 401 => Response401::class, 403 => Response403::class, 404 => Response404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
