<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum ApiPropertiesSearchResponseV1SaleStatus: string
{
    case Active = 'active';
    case Hold = 'hold';
    case None = 'none';
    case Reserved = 'reserved';
    case Sold = 'sold';
}
