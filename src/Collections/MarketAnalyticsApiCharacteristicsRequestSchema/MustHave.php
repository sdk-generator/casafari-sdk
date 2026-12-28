<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApiCharacteristicsRequestSchema;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalCharacteristicEnum;
use \TypedArray\TypedCollection;

final class MustHave extends TypedCollection
{
    protected MarketAnalyticsApiExternalCharacteristicEnum $type;
}
