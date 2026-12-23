<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum ApiPropertyDetailResponseV1RentStatus: string
{
    case Active = 'active';
    case Hold = 'hold';
    case None = 'none';
    case Rented = 'rented';
    case Reserved = 'reserved';
}
