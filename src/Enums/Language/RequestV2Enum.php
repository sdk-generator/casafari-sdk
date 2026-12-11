<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\Language;

/**
 * Language of the Builder session.
 *
 * Used by:
 * - ApiAIBuilderRequestV2.Language
 */
enum RequestV2Enum: string
{
    case En = 'en';
    case Es = 'es';
    case Pt = 'pt';
}
