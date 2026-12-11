<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\Operation;

/**
 * Used by:
 * - AlertsApiOperationEnum
 * - ApiAlertDocumentsV1.OperationsItem
 * - ApiAlertsFeedV1.Filter.Operation
 * - ApiAlertsSearchFilterV1.Operation
 * - ApiComparablesPricesRequestV1.Operation
 * - ApiPropertiesSearchResponseV1.OperationsItem
 * - ApiPropertiesSearchResponseV2.OperationsItem
 * - ApiPropertyDetailResponseV1.OperationsItem
 * - ApiSearchComparablesRequestV1.Business_type
 * - ApiSearchComparablesRequestV1.Operation
 * - ApiSearchComparablesRequestV2.Business_type
 * - ApiSearchComparablesRequestV2.Operation
 * - and 4 more
 */
enum AlertsApiEnum: string
{
    case Rent = 'rent';
    case Sale = 'sale';
}
