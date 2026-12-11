<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - ApiCreateSmartLinkRequestV1.Settings.Components_to_includeItem
 */
enum ComponentsToIncludeEnum: string
{
    case Comparables = 'comparables';
    case DaysOnMarket = 'days_on_market';
    case History = 'history';
    case LocationIntelligence = 'location_intelligence';
    case MarketAnalytics = 'market_analytics';
    case Price = 'price';
    case PriceChange = 'price_change';
    case Sources = 'sources';
    case Valuation = 'valuation';
}
