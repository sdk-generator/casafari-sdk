<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTO\MarketAnalyticsApiValidationError;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiHTTPValidationErrorDetail extends TypedCollection
{
    protected MarketAnalyticsApiValidationError $type;
}
