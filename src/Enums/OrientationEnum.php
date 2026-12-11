<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - AlertsApiOrientationEnum
 * - ApiAlertDocumentsV1.Features.Orientation
 * - ApiAlertsFeedV1.Filter.Orientation
 * - ApiAlertsSearchFilterV1.Orientation
 * - ApiComparablesPricesRequestV1.Orientation
 * - ApiPropertiesSearchRequestV1.Orientation
 * - ApiPropertiesSearchRequestV2.Orientation
 * - ApiPropertiesSearchResponseV1.Features.Orientation
 * - ApiPropertiesSearchResponseV2.Features.Orientation
 * - ApiPropertyDetailResponseV1.Features.Orientation
 * - ApiSearchComparablesRequestV1.Orientation
 * - ApiSearchComparablesRequestV2.Orientation
 * - and 5 more
 */
enum OrientationEnum: string
{
    case Exterior = 'exterior';
    case Interior = 'interior';
}
