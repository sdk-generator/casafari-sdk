<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiAnalysisResponse extends DTO
{
    #[Required]
    public int $average_days_on_the_market;

    #[Required]
    public MarketAnalyticsApiPriceEstimation $price_estimation;

    #[Required]
    public MarketAnalyticsApiPriceEvolution $price_evolution;

    #[Required]
    public MarketAnalyticsApiPriceStatistics $price_statistics;

    #[Required]
    public MarketAnalyticsApiPriceEvolution $summary_price_evolution;
}
