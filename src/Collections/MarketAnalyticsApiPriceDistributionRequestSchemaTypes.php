<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiEstateTypeEnum;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiPriceDistributionRequestSchemaTypes extends TypedCollection
{
    protected AlertsApiEstateTypeEnum $type;
}
