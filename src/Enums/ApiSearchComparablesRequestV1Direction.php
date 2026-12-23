<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum ApiSearchComparablesRequestV1Direction: string
{
    case East = 'east';
    case North = 'north';
    case South = 'south';
    case West = 'west';
}
