<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\MarketAnalyticsApiPropertiesDistributionResponseSchemaProperties;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiPropertiesDistributionResponseSchema extends DTO
{
    #[Required]
    public MarketAnalyticsApiPropertiesDistributionResponseSchemaProperties $properties;

    #[Required]
    public MarketAnalyticsApiPropertiesDistributionQuartiles $quartiles;
}
