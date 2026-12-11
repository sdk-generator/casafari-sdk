<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - AlertsApiSaleStatusEnum
 * - ApiAlertDocumentsV1.Sale_status
 * - ApiPropertiesSearchResponseV1.ListingsItem.Sale_status
 * - ApiPropertiesSearchResponseV1.Sale_status
 * - ApiPropertiesSearchResponseV2.ListingsItem.Sale_status
 * - ApiPropertiesSearchResponseV2.Sale_status
 * - ApiPropertyDetailResponseV1.ListingsItem.Sale_status
 * - ApiPropertyDetailResponseV1.Sale_status
 * - ApiSearchComparablesResponseV1.ResultsItem.Sale_status
 * - ApiSearchComparablesResponseV2.Dvf_resultsItem.Sale_status
 * - ApiSearchComparablesResponseV2.ResultsItem.Sale_status
 * - ApiSearchNewDevelopmentComparablesResponseV2.Dvf_resultsItem.Sale_status
 * - and 1 more
 */
enum SaleStatusEnum: string
{
    case Active = 'active';
    case Hold = 'hold';
    case None = 'none';
    case Reserved = 'reserved';
    case Sold = 'sold';
}
