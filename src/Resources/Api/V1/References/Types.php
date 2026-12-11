<?php
declare(strict_types=1);

namespace CasafariSDK\Resources\Api\V1\References;

final class Types extends \CasafariSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/v1/references/types',
        'security' => [
            [
                'HTTPBearer' => [],
            ],
            [
                'OAuth2ClientCredentials' => [],
            ],
        ],
        'errorResponses' => [
            401 => [
                'type' => '\\CasafariSDK\\Responses\\Errors\\Status401Response',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\CasafariSDK\\Responses\\Errors\\Status403Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CasafariSDK\\Collections\\Api\\TypesV1Array',
    ];

    /**
     * Get types (v1)
     *
     * Returns a list of all possible estate types.
     */
    public function get(): \CasafariSDK\Collections\Api\TypesV1Array
    {
        /** @var \CasafariSDK\Collections\Api\TypesV1Array $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }

}
