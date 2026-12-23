<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\MarketAnalyticsApiMarketMedianRequestTypeIds;
use \CasafariSDK\Enums\MarketAnalyticsApiBusinessTypeEnum;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiMarketMedianRequest extends DTO
{
    #[Required]
    public int $country_id;

    public bool $exclude_outliers;

    #[Required]
    public int $location_id;

    #[Required]
    public MarketAnalyticsApiBusinessTypeEnum $operation;

    #[Required, Items(min: 1)]
    public MarketAnalyticsApiMarketMedianRequestTypeIds $type_ids;
}
