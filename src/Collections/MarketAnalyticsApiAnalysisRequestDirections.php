<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalDirectionEnum;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiAnalysisRequestDirections extends TypedCollection
{
    protected MarketAnalyticsApiExternalDirectionEnum $type;
}
