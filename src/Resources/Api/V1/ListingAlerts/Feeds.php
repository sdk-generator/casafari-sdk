<?php
declare(strict_types=1);

namespace CasafariSDK\Resources\Api\V1\ListingAlerts;

final class Feeds extends \CasafariSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/v1/listing-alerts/feeds',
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
        'responseType' => '\\CasafariSDK\\Collections\\Api\\AlertsFeedV1Array',
    ];

    /**
     * Get feeds list (v1)
     *
     * Returns all alerts feeds for currently authenticated user.
     */
    public function get(?\CasafariSDK\Params\Query\Api\V1\ListingAlerts\Feeds\Get $query = null): \CasafariSDK\Collections\Api\AlertsFeedV1Array
    {
        /** @var \CasafariSDK\Collections\Api\AlertsFeedV1Array $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/api/v1/listing-alerts/feeds',
        'security' => [
            [
                'HTTPBearer' => [],
            ],
            [
                'OAuth2ClientCredentials' => [],
            ],
        ],
        'success' => [
            201,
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
        'responseType' => '\\CasafariSDK\\DTOs\\Api\\AlertsFeedV1',
        'requestBody' => [
            'type' => '\\CasafariSDK\\DTOs\\Api\\AlertsFeedV1',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Create feed (v1)
     *
     * Create alerts feed for currently authenticated user.<br/>
     *     Feed is a predefined set of conditions to filter alerts by.<br/>
     *     The `id` of created feed then should be used as URL parameter for
     *     [get alerts by feed](/#operation/getAlertsFeed) endpoint
     *     to get alerts filtered by feed filter conditions.
     */
    public function post(\CasafariSDK\DTOs\Api\AlertsFeedV1|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \CasafariSDK\DTOs\Api\AlertsFeedV1
    {
        /** @var \CasafariSDK\DTOs\Api\AlertsFeedV1 $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/api/v1/listing-alerts/feeds/{id}',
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
        'responseType' => '\\CasafariSDK\\Responses\\Api\\V1\\ListingAlerts\\Feeds\\ById\\Delete',
    ];

    /**
     * Delete feed (v1)
     *
     * Delete alerts feed (by feed ID) for currently authenticated user.
     */
    public function deleteById(string $id): \CasafariSDK\Responses\Api\V1\ListingAlerts\Feeds\ById\Delete
    {
        /** @var \CasafariSDK\Responses\Api\V1\ListingAlerts\Feeds\ById\Delete $result */
        $result = $this->executeInputs(self::operation(self::DELETE_BY_ID), path: ['id' => $id]);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/api/v1/listing-alerts/feeds/{id}',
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
            404 => [
                'type' => '\\CasafariSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CasafariSDK\\Collections\\Responses\\Api\\V1\\ListingAlerts\\Feeds\\ById\\Get\\FeedsByIdResponseArray',
    ];

    /**
     * Get alerts by feed (v1)
     *
     * Returns paginated list of alerts (by feed ID) for currently authenticated user.
     */
    public function getById(string $id, ?\CasafariSDK\Params\Query\Api\V1\ListingAlerts\Feeds\ById\Get $query = null): \CasafariSDK\Collections\Responses\Api\V1\ListingAlerts\Feeds\ById\Get\FeedsByIdResponseArray
    {
        /** @var \CasafariSDK\Collections\Responses\Api\V1\ListingAlerts\Feeds\ById\Get\FeedsByIdResponseArray $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: ['id' => $id], query: $query);
        return $result;
    }

}
