<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApiAnalysisRequest;

use \CasafariSDK\Enums\MarketAnalyticsApiExternalViewEnum;
use \TypedArray\TypedCollection;

final class Views extends TypedCollection
{
    protected MarketAnalyticsApiExternalViewEnum $type;
}
