<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{
    MarketAnalyticsApiCharacteristicsRequestSchemaExclude, MarketAnalyticsApiCharacteristicsRequestSchemaMustHave
};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiCharacteristicsRequestSchema extends DTO
{
    public MarketAnalyticsApiCharacteristicsRequestSchemaExclude $exclude;

    public MarketAnalyticsApiCharacteristicsRequestSchemaMustHave $must_have;
}
