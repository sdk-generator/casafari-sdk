<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\CountryCode;

/**
 * Used by:
 * - ApiSearchComparablesResponseV2.Transactional_dataItem.Country_code
 * - ApiSearchNewDevelopmentComparablesResponseV2.Transactional_dataItem.Country_code
 */
enum TransactionalDataEnum: string
{
    case ES = 'ES';
    case FR = 'FR';
    case IT = 'IT';
    case PL = 'PL';
    case PT = 'PT';
}
