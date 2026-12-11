<?php
declare(strict_types=1);

namespace CasafariSDK\Resources\Api\V1\References;

final class Sources extends \CasafariSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/v1/references/sources',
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
        'responseType' => '\\CasafariSDK\\Collections\\Api\\SourcesV1Array',
    ];

    /**
     * Get sources (v1)
     *
     * Returns a list of all domains for the requested location.
     */
    public function get(?\CasafariSDK\Params\Query\Api\V1\References\Sources\Get $query = null): \CasafariSDK\Collections\Api\SourcesV1Array
    {
        if ($query === null) { throw new \InvalidArgumentException('Required query parameters are absent.'); }
        /** @var \CasafariSDK\Collections\Api\SourcesV1Array $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

}
