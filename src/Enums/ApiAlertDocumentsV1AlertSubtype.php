<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum ApiAlertDocumentsV1AlertSubtype: string
{
    case Delisted = 'delisted';
    case NewModel = 'new';
    case PriceDown = 'price_down';
    case PriceUp = 'price_up';
    case Reserved = 'reserved';
    case Sold = 'sold';
}
