<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\MarketAnalyticsApiPriceDistributionUnitResponseSchema;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiPostDistributionsPricesResponse200 extends TypedCollection
{
    protected MarketAnalyticsApiPriceDistributionUnitResponseSchema $type;
}
