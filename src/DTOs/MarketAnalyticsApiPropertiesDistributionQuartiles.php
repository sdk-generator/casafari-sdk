<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiPropertiesDistributionQuartiles extends DTO
{
    #[Required]
    public float $lower;

    #[Required]
    public float $mean;

    #[Required]
    public float $upper;
}
