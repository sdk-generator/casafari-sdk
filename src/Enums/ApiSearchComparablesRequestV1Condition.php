<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum ApiSearchComparablesRequestV1Condition: string
{
    case NewModel = 'new';
    case Other = 'other';
    case Ruin = 'ruin';
    case Used = 'used';
    case VeryGood = 'very-good';
}
