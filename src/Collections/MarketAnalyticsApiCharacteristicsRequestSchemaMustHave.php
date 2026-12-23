<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalCharacteristicEnum;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiCharacteristicsRequestSchemaMustHave extends TypedCollection
{
    protected MarketAnalyticsApiExternalCharacteristicEnum $type;
}
