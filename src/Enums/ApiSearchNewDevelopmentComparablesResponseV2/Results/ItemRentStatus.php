<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\ApiSearchNewDevelopmentComparablesResponseV2\Results;

enum ItemRentStatus: string
{
    case Active = 'active';
    case Hold = 'hold';
    case None = 'none';
    case Rented = 'rented';
    case Reserved = 'reserved';
}
