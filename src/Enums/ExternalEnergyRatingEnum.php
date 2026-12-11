<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - ApiComparablesPricesRequestV1.Energy_certificate
 * - ApiComparablesPricesRequestV1.Energy_certificatesItem
 * - ApiComparablesPricesRequestV1.Energy_ratingsItem
 * - ApiPropertiesSearchRequestV1.Energy_certificate
 * - ApiPropertiesSearchRequestV1.Energy_certificatesItem
 * - ApiPropertiesSearchRequestV1.Energy_ratingsItem
 * - ApiPropertiesSearchRequestV2.Energy_certificate
 * - ApiPropertiesSearchRequestV2.Energy_certificatesItem
 * - ApiPropertiesSearchRequestV2.Energy_ratingsItem
 * - ApiSearchComparablesRequestV1.Energy_certificate
 * - ApiSearchComparablesRequestV1.Energy_certificatesItem
 * - ApiSearchComparablesRequestV1.Energy_ratingsItem
 * - and 5 more
 */
enum ExternalEnergyRatingEnum: string
{
    case A = 'A';
    case A2 = 'A+';
    case B = 'B';
    case C = 'C';
    case D = 'D';
    case E = 'E';
    case F = 'F';
    case G = 'G';
    case H = 'H';
    case Unknown = 'Unknown';
}
