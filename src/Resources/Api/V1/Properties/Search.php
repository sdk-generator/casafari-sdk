<?php
declare(strict_types=1);

namespace CasafariSDK\Resources\Api\V1\Properties;

final class Search extends \CasafariSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/api/v1/properties/search',
        'security' => [
            [
                'HTTPBearer' => [],
            ],
            [
                'OAuth2ClientCredentials' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\CasafariSDK\\Responses\\Errors\\Status400Response',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\CasafariSDK\\Responses\\Errors\\Status401Response',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\CasafariSDK\\Responses\\Errors\\Status403Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CasafariSDK\\Collections\\Responses\\Api\\V1\\Properties\\Search\\Post\\PropertiesSearchResponseArray',
        'requestBody' => [
            'type' => '\\CasafariSDK\\DTOs\\Api\\PropertiesSearchRequestV1',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Search properties (v1)
     *
     * Search properties.
     */
    public function post(\CasafariSDK\DTOs\Api\PropertiesSearchRequestV1|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\CasafariSDK\Params\Query\Api\V1\Properties\Search\Post $query = null): \CasafariSDK\Collections\Responses\Api\V1\Properties\Search\Post\PropertiesSearchResponseArray
    {
        /** @var \CasafariSDK\Collections\Responses\Api\V1\Properties\Search\Post\PropertiesSearchResponseArray $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body, query: $query);
        return $result;
    }

    private const array GET_BY_PROPERTY_ID = [
        'method' => 'GET',
        'path' => '/api/v1/properties/search/{property_id}',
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
            404 => [
                'type' => '\\CasafariSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CasafariSDK\\Collections\\Responses\\Api\\V1\\Properties\\Search\\ByPropertyId\\Get\\SearchByPropertyIdResponseArray',
    ];

    /**
     * Get property by ID (v1)
     *
     * Returns a property object.
     */
    public function getByPropertyId(string $property_id, ?\CasafariSDK\Params\Query\Api\V1\Properties\Search\ByPropertyId\Get $query = null): \CasafariSDK\Collections\Responses\Api\V1\Properties\Search\ByPropertyId\Get\SearchByPropertyIdResponseArray
    {
        /** @var \CasafariSDK\Collections\Responses\Api\V1\Properties\Search\ByPropertyId\Get\SearchByPropertyIdResponseArray $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_PROPERTY_ID), path: ['property_id' => $property_id], query: $query);
        return $result;
    }

}
