<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - AlertsApiAlertSubtypeEnum
 * - ApiAlertDocumentsV1.Alert_subtype
 * - ApiAlertsFeedV1.Filter.Alert_subtypesItem
 * - ApiAlertsSearchFilterV1.Alert_subtypesItem
 * - Api.V1.ListingAlerts.Feeds.ById.Get.Query.Alert_subtype
 * - Api.V1.ListingAlerts.Search.Post.Query.Alert_subtype
 */
enum AlertSubtypeEnum: string
{
    case Delisted = 'delisted';
    case New_ = 'new';
    case PriceDown = 'price_down';
    case PriceUp = 'price_up';
    case Reserved = 'reserved';
    case Sold = 'sold';
}
