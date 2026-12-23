<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\ApiAlertsFeedV1;

enum FilterConditions: string
{
    case NewModel = 'new';
    case Other = 'other';
    case Ruin = 'ruin';
    case Used = 'used';
    case VeryGood = 'very-good';
}
