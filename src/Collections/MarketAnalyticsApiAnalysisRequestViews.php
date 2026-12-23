<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalViewEnum;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiAnalysisRequestViews extends TypedCollection
{
    protected MarketAnalyticsApiExternalViewEnum $type;
}
