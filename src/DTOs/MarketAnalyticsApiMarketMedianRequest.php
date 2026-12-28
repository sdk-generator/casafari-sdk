<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\MarketAnalyticsApiMarketMedianRequest\TypeIds;
use \CasafariSDK\Enums\MarketAnalyticsApiBusinessTypeEnum;
use \SDKRuntime\Attributes\{Length, Required};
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

    #[Required, Length(min: 1)]
    public TypeIds $type_ids;
}
