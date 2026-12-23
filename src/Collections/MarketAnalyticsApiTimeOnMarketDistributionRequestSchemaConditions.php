<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalConditionEnum;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiTimeOnMarketDistributionRequestSchemaConditions extends TypedCollection
{
    protected MarketAnalyticsApiExternalConditionEnum $type;
}
