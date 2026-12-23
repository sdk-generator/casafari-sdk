<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalEnergyRatingEnum;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiAnalysisRequestEnergyRatings extends TypedCollection
{
    protected MarketAnalyticsApiExternalEnergyRatingEnum $type;
}
