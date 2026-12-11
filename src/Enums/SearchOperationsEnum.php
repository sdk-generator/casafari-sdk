<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - ApiPropertiesSearchRequestV1.Search_operationsItem
 * - ApiPropertiesSearchRequestV2.Search_operationsItem
 */
enum SearchOperationsEnum: string
{
    case Rent = 'rent';
    case RentHold = 'rent_hold';
    case Rented = 'rented';
    case Sale = 'sale';
    case SaleHold = 'sale_hold';
    case Sold = 'sold';
}
