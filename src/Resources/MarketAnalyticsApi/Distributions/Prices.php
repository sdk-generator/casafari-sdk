<?php
declare(strict_types=1);

namespace CasafariSDK\Resources\MarketAnalyticsApi\Distributions;

final class Prices extends \CasafariSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/market-analytics-api/distributions/prices',
        'security' => [
            [
                'HTTPBearer' => [],
            ],
            [
                'OAuth2ClientCredentials' => [],
            ],
        ],
        'success' => [
            200,
            204,
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\CasafariSDK\\DTOs\\MarketAnalyticsApi\\Error\\Response',
                'schemaNullable' => false,
            ],
            422 => [
                'type' => '\\CasafariSDK\\DTOs\\MarketAnalyticsApi\\HTTPValidationError',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\CasafariSDK\\Collections\\MarketAnalyticsApi\\PriceDistributionUnit\\ResponseSchemaArray',
                'schemaNullable' => false,
            ],
            204 => [
                'type' => NULL,
                'schemaNullable' => false,
            ],
        ],
        'requestBody' => [
            'type' => '\\CasafariSDK\\DTOs\\MarketAnalyticsApi\\PriceDistribution\\RequestSchema',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Price Distribution
     *
     * Returns the number of properties distributed across price ranges.<br>Each range is defined by price boundaries and shows the number of properties with prices falling within those boundaries.
     */
    public function post(\CasafariSDK\DTOs\MarketAnalyticsApi\PriceDistribution\RequestSchema $body): ?\CasafariSDK\Collections\MarketAnalyticsApi\PriceDistributionUnit\ResponseSchemaArray
    {
        /** @var ?\CasafariSDK\Collections\MarketAnalyticsApi\PriceDistributionUnit\ResponseSchemaArray $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }

}
