<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiOrientationEnum;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiAnalysisRequestOrientations extends TypedCollection
{
    protected AlertsApiOrientationEnum $type;
}
