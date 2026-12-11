<?php
declare(strict_types=1);

namespace CasafariSDK\Resources\Api\V1\ListingAlerts;

final class Search extends \CasafariSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/api/v1/listing-alerts/search',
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
        'responseType' => '\\CasafariSDK\\Collections\\Responses\\Api\\V1\\ListingAlerts\\Search\\Post\\ListingAlertsSearchResponseArray',
        'requestBody' => [
            'type' => '\\CasafariSDK\\DTOs\\Api\\AlertsSearchFilterV1',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Search alerts (v1)
     *
     * Returns paginated list of alerts (by requested parameters) for currently authenticated user.
     */
    public function post(\CasafariSDK\DTOs\Api\AlertsSearchFilterV1|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\CasafariSDK\Params\Query\Api\V1\ListingAlerts\Search\Post $query = null): \CasafariSDK\Collections\Responses\Api\V1\ListingAlerts\Search\Post\ListingAlertsSearchResponseArray
    {
        /** @var \CasafariSDK\Collections\Responses\Api\V1\ListingAlerts\Search\Post\ListingAlertsSearchResponseArray $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body, query: $query);
        return $result;
    }

}
