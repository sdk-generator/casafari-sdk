<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum MarketAnalyticsApiDataPointIntervalEnum: string
{
    case Month = 'month';
    case Quarter = 'quarter';
    case Week = 'week';
    case Year = 'year';
}
