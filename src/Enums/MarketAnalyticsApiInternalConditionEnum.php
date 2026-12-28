<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum MarketAnalyticsApiInternalConditionEnum: string
{
    case NewModel = 'new';
    case ToRefurbish = 'to-refurbish';
    case Unknown = 'unknown';
    case Used = 'used';
    case VeryGood = 'very-good';
}
