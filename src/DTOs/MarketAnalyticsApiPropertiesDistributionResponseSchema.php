<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\MarketAnalyticsApiPropertiesDistributionUnitArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiPropertiesDistributionResponseSchema extends DTO
{
    #[Required]
    public MarketAnalyticsApiPropertiesDistributionUnitArray $properties;

    #[Required]
    public MarketAnalyticsApiPropertiesDistributionQuartiles $quartiles;
}
