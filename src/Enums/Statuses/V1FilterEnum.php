<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\Statuses;

/**
 * Used by:
 * - ApiAlertsFeedV1.Filter.StatusesItem
 * - ApiAlertsSearchFilterV1.StatusesItem
 */
enum V1FilterEnum: string
{
    case Active = 'active';
    case Hold = 'hold';
    case Rented = 'rented';
    case Reserved = 'reserved';
    case Sold = 'sold';
}
