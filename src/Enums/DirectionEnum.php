<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - AlertsApiDirectionEnum
 * - ApiAlertDocumentsV1.Features.Direction
 * - ApiAlertDocumentsV1.Features.DirectionsItem
 * - ApiAlertsFeedV1.Filter.Direction
 * - ApiAlertsFeedV1.Filter.DirectionsItem
 * - ApiAlertsSearchFilterV1.Direction
 * - ApiAlertsSearchFilterV1.DirectionsItem
 * - ApiComparablesPricesRequestV1.DirectionsItem
 * - ApiPropertiesSearchRequestV1.Direction
 * - ApiPropertiesSearchRequestV1.DirectionsItem
 * - ApiPropertiesSearchRequestV2.Direction
 * - ApiPropertiesSearchRequestV2.DirectionsItem
 * - and 18 more
 */
enum DirectionEnum: string
{
    case East = 'east';
    case North = 'north';
    case South = 'south';
    case West = 'west';
}
