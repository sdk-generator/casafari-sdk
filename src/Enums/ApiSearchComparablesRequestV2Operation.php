<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum ApiSearchComparablesRequestV2Operation: string
{
    case Rent = 'rent';
    case Sale = 'sale';
}
