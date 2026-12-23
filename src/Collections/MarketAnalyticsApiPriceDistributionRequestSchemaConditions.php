<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalConditionEnum;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiPriceDistributionRequestSchemaConditions extends TypedCollection
{
    protected MarketAnalyticsApiExternalConditionEnum $type;
}
