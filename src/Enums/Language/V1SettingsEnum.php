<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\Language;

/**
 * Language of the share page.
 *
 * Used by:
 * - ApiCreateSmartLinkRequestV1.Settings.Language
 */
enum V1SettingsEnum: string
{
    case De = 'de';
    case En = 'en';
    case Es = 'es';
    case Fr = 'fr';
    case It = 'it';
    case Pt = 'pt';
}
