<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Language to use for the location name in the response. One of: en, pt, es, de.
 *
 * Used by:
 * - ApiLocationsTypeAheadFilterV1.Lang
 */
enum LangEnum: string
{
    case De = 'de';
    case En = 'en';
    case Es = 'es';
    case Pt = 'pt';
}
