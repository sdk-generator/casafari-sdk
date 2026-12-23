<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalEstateTypeEnum;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiHeatMapRequestSchemaTypes extends TypedCollection
{
    protected MarketAnalyticsApiExternalEstateTypeEnum $type;
}
