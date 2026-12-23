<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum ApiAlertsSearchFilterV1StatusesItem: string
{
    case Active = 'active';
    case Hold = 'hold';
    case Rented = 'rented';
    case Reserved = 'reserved';
    case Sold = 'sold';
}
