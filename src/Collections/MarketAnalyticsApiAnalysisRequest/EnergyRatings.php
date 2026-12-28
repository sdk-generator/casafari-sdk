<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApiAnalysisRequest;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalEnergyRatingEnum;
use \TypedArray\TypedCollection;

final class EnergyRatings extends TypedCollection
{
    protected MarketAnalyticsApiExternalEnergyRatingEnum $type;
}
