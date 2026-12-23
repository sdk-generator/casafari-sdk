<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\ApiSearchNewDevelopmentComparablesResponseV2\DvfResults;

enum ItemSaleStatus: string
{
    case Active = 'active';
    case Hold = 'hold';
    case None = 'none';
    case Reserved = 'reserved';
    case Sold = 'sold';
}
