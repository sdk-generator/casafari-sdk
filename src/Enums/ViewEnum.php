<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - AlertsApiViewEnum
 * - ApiAlertDocumentsV1.Features.View
 * - ApiAlertDocumentsV1.Features.ViewsItem
 * - ApiAlertsFeedV1.Filter.View
 * - ApiAlertsFeedV1.Filter.ViewsItem
 * - ApiAlertsSearchFilterV1.View
 * - ApiAlertsSearchFilterV1.ViewsItem
 * - ApiComparablesPricesRequestV1.ViewsItem
 * - ApiPropertiesSearchRequestV1.View
 * - ApiPropertiesSearchRequestV1.ViewsItem
 * - ApiPropertiesSearchRequestV2.View
 * - ApiPropertiesSearchRequestV2.ViewsItem
 * - and 18 more
 */
enum ViewEnum: string
{
    case City = 'city';
    case Golf = 'golf';
    case Landscape = 'landscape';
    case Park = 'park';
    case Water = 'water';
}
