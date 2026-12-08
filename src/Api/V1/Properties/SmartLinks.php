<?php
declare(strict_types=1);

namespace CasafariSDK\Api\V1\Properties;

final class SmartLinks extends \CasafariSDK\CasafariAPISDK
{
    /** POST /api/v1/properties/smart-links [operationId: api__post__v1__properties__smart-links] */
    /**
     * Create a smart link (BETA) (v1)
     *
     * Generates a smart link that provides detailed property information
     *     with customizable components, branding, and user/company information overrides.
     */
    public static function post(\CasafariSDK\DTOs\Api\CreateSmartLinkRequestV1|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \CasafariSDK\DTOs\Api\CreateSmartLinkResponseV1
    {
        return self::client()->resource(\CasafariSDK\Resources\Api\V1\Properties\SmartLinks::class)->post($body);
    }

}
