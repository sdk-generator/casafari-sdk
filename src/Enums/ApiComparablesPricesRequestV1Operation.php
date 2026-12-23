<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum ApiComparablesPricesRequestV1Operation: string
{
    case Rent = 'rent';
    case Sale = 'sale';
}
