<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\ApiAlertsFeedV1;

enum FilterStatuses: string
{
    case Active = 'active';
    case Hold = 'hold';
    case Rented = 'rented';
    case Reserved = 'reserved';
    case Sold = 'sold';
}
