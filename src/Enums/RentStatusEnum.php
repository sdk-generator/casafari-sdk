<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - AlertsApiRentStatusEnum
 * - ApiAlertDocumentsV1.Rent_status
 * - ApiPropertiesSearchResponseV1.ListingsItem.Rent_status
 * - ApiPropertiesSearchResponseV1.Rent_status
 * - ApiPropertiesSearchResponseV2.ListingsItem.Rent_status
 * - ApiPropertiesSearchResponseV2.Rent_status
 * - ApiPropertyDetailResponseV1.ListingsItem.Rent_status
 * - ApiPropertyDetailResponseV1.Rent_status
 * - ApiSearchComparablesResponseV1.ResultsItem.Rent_status
 * - ApiSearchComparablesResponseV2.ResultsItem.Rent_status
 * - ApiSearchNewDevelopmentComparablesResponseV2.ResultsItem.Rent_status
 */
enum RentStatusEnum: string
{
    case Active = 'active';
    case Hold = 'hold';
    case None = 'none';
    case Rented = 'rented';
    case Reserved = 'reserved';
}
