<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - AlertsApiFeedStatusEnum
 */
enum FeedStatusEnum: string
{
    case Active = 'active';
    case Inactive = 'inactive';
}
