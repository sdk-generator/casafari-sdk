<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApiAnalysisRequest;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalFloorEnum;
use \TypedArray\TypedCollection;

final class Floors extends TypedCollection
{
    protected MarketAnalyticsApiExternalFloorEnum $type;
}
