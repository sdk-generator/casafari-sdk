<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - AlertsApiConditionEnum
 * - ApiAlertDocumentsV1.Condition
 * - ApiAlertsFeedV1.Filter.ConditionsItem
 * - ApiAlertsSearchFilterV1.ConditionsItem
 * - ApiComparablesPricesRequestV1.Condition
 * - ApiPropertiesSearchRequestV1.ConditionsItem
 * - ApiPropertiesSearchRequestV2.ConditionsItem
 * - ApiPropertiesSearchResponseV1.Condition
 * - ApiPropertiesSearchResponseV2.Condition
 * - ApiPropertyDetailResponseV1.Condition
 * - ApiSearchComparablesRequestV1.Condition
 * - ApiSearchComparablesRequestV2.Condition
 * - and 4 more
 */
enum ConditionEnum: string
{
    case New_ = 'new';
    case Other = 'other';
    case Ruin = 'ruin';
    case Used = 'used';
    case VeryGood = 'very-good';
}
