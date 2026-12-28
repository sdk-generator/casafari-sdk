<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum ApiSearchComparablesRequestV1BusinessType: string
{
    case Rent = 'rent';
    case Sale = 'sale';
}
