<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\MarketAnalyticsApiTimeSeriesUnitResponseSchema;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiPostTimeSeriesResponse200 extends TypedCollection
{
    protected MarketAnalyticsApiTimeSeriesUnitResponseSchema $type;
}
