<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\Operation;

/**
 * Operation type. Only `sale` is supported.
 *
 * Used by:
 * - ApiSearchNewDevelopmentComparablesRequestV2.Operation
 */
enum RequestV2Enum: string
{
    case Sale = 'sale';
}
