<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApiTimeSeriesRequestSchema;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalEstateTypeEnum;
use \TypedArray\TypedCollection;

final class Types extends TypedCollection
{
    protected MarketAnalyticsApiExternalEstateTypeEnum $type;
}
