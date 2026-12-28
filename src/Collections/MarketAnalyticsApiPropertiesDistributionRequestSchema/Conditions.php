<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApiPropertiesDistributionRequestSchema;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalConditionEnum;
use \TypedArray\TypedCollection;

final class Conditions extends TypedCollection
{
    protected MarketAnalyticsApiExternalConditionEnum $type;
}
