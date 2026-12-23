<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalEnergyRatingEnum;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesRequestV2EnergyCertificates extends TypedCollection
{
    protected MarketAnalyticsApiExternalEnergyRatingEnum $type;
}
