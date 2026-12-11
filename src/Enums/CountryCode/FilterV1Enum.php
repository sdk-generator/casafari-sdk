<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\CountryCode;

/**
 * Country code following the ISO 3166-1 alpha-2 rules.
 *
 * Used by:
 * - ApiZipCodeBoundaryFilterV1.Country_code
 */
enum FilterV1Enum: string
{
    case AD = 'AD';
    case DE = 'DE';
    case ES = 'ES';
    case FR = 'FR';
    case GP = 'GP';
    case GY = 'GY';
    case MC = 'MC';
    case MQ = 'MQ';
    case RE = 'RE';
    case YT = 'YT';
}
