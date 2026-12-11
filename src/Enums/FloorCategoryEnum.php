<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - AlertsApiFloorCategoryEnum
 * - ApiAlertDocumentsV1.Features.Floor
 * - ApiAlertsFeedV1.Filter.Floor
 * - ApiAlertsFeedV1.Filter.FloorsItem
 * - ApiAlertsSearchFilterV1.Floor
 * - ApiAlertsSearchFilterV1.FloorsItem
 * - ApiComparablesPricesRequestV1.FloorsItem
 * - ApiPropertiesSearchRequestV1.Floor
 * - ApiPropertiesSearchRequestV1.FloorsItem
 * - ApiPropertiesSearchRequestV2.Floor
 * - ApiPropertiesSearchRequestV2.FloorsItem
 * - ApiPropertiesSearchResponseV1.Features.Floor
 * - and 11 more
 */
enum FloorCategoryEnum: string
{
    case Ground = 'ground';
    case Middle = 'middle';
    case NoFloor = 'no_floor';
    case Top = 'top';
}
