<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum ApiAlertDocumentsV1RentStatus: string
{
    case Active = 'active';
    case Hold = 'hold';
    case None = 'none';
    case Rented = 'rented';
    case Reserved = 'reserved';
}
