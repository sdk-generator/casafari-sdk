<?php
declare(strict_types=1);

namespace CasafariSDK\Resources\Api\V1\References;

final class Conditions extends \CasafariSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/v1/references/conditions',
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
        'responseType' => '\\CasafariSDK\\Collections\\Api\\ConditionsV1Array',
    ];

    /**
     * Get conditions (v1)
     *
     * Returns a list of all possible estate conditions.
     */
    public function get(): \CasafariSDK\Collections\Api\ConditionsV1Array
    {
        /** @var \CasafariSDK\Collections\Api\ConditionsV1Array $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }

}
