<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalFloorEnum;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiAnalysisRequestFloors extends TypedCollection
{
    protected MarketAnalyticsApiExternalFloorEnum $type;
}
