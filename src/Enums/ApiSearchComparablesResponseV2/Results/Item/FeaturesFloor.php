<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\ApiSearchComparablesResponseV2\Results\Item;

enum FeaturesFloor: string
{
    case Ground = 'ground';
    case Middle = 'middle';
    case NoFloor = 'no_floor';
    case Top = 'top';
}
