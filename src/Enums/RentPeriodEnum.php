<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Rent period.
 *
 * Used by:
 * - ApiAlertDocumentsV1.Rent_period
 * - ApiPropertiesSearchResponseV1.Rent_period
 * - ApiPropertiesSearchResponseV2.Rent_period
 * - ApiPropertyDetailResponseV1.Rent_period
 * - ApiSearchComparablesResponseV1.ResultsItem.Rent_period
 * - ApiSearchComparablesResponseV2.ResultsItem.Rent_period
 * - ApiSearchNewDevelopmentComparablesResponseV2.ResultsItem.Rent_period
 */
enum RentPeriodEnum: string
{
    case Day = 'day';
    case Fortnight = 'fortnight';
    case Month = 'month';
    case None = 'none';
    case Week = 'week';
    case Year = 'year';
}
