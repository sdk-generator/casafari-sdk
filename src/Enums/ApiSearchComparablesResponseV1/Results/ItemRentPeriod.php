<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\ApiSearchComparablesResponseV1\Results;

enum ItemRentPeriod: string
{
    case Day = 'day';
    case Fortnight = 'fortnight';
    case Month = 'month';
    case None = 'none';
    case Week = 'week';
    case Year = 'year';
}
