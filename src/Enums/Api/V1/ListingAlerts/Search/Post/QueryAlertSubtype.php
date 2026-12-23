<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\Api\V1\ListingAlerts\Search\Post;

enum QueryAlertSubtype: string
{
    case Delisted = 'delisted';
    case NewModel = 'new';
    case PriceDown = 'price_down';
    case PriceUp = 'price_up';
    case Reserved = 'reserved';
    case Sold = 'sold';
}
