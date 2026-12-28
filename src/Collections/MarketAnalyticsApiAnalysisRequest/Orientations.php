<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApiAnalysisRequest;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalOrientationEnum;
use \TypedArray\TypedCollection;

final class Orientations extends TypedCollection
{
    protected MarketAnalyticsApiExternalOrientationEnum $type;
}
