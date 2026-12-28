<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum ApiAlertDocumentsV1AlertType: string
{
    case NewModel = 'new';
    case RentPrice = 'rent_price';
    case RentStatus = 'rent_status';
    case SalePrice = 'sale_price';
    case SaleStatus = 'sale_status';
}
