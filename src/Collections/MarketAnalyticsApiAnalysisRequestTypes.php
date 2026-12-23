<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiEstateTypeEnum;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiAnalysisRequestTypes extends TypedCollection
{
    protected AlertsApiEstateTypeEnum $type;
}
