<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Price type of the comparable. Always `asking`: comparables are based on asking prices.
 *
 * Used by:
 * - ApiSearchNewDevelopmentComparablesResponseV2.ResultsItem.Price_type
 */
enum PriceTypeEnum: string
{
    case Asking = 'asking';
}
