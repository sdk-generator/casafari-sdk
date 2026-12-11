<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * The type of the alert.
 *
 * Used by:
 * - ApiAlertDocumentsV1.Alert_type
 */
enum AlertTypeEnum: string
{
    case New_ = 'new';
    case RentPrice = 'rent_price';
    case RentStatus = 'rent_status';
    case SalePrice = 'sale_price';
    case SaleStatus = 'sale_status';
}
