<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\MarketAnalyticsApiValidationError;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiValidationErrorArray extends TypedCollection
{
    protected MarketAnalyticsApiValidationError $type;
}
