<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\MarketAnalyticsApiCharacteristicsRequestSchema\{Exclude, MustHave};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiCharacteristicsRequestSchema extends DTO
{
    public Exclude $exclude;

    public MustHave $must_have;
}
