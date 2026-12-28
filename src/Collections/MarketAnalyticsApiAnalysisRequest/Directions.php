<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApiAnalysisRequest;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalDirectionEnum;
use \TypedArray\TypedCollection;

final class Directions extends TypedCollection
{
    protected MarketAnalyticsApiExternalDirectionEnum $type;
}
