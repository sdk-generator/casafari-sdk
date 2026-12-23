<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalEnergyRatingEnum;
use \TypedArray\TypedCollection;

final class ApiComparablesPricesRequestV1EnergyCertificates extends TypedCollection
{
    protected MarketAnalyticsApiExternalEnergyRatingEnum $type;
}
