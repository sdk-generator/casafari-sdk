<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiStatisticsByMonths extends DTO
{
    #[Required]
    public int $for_the_last_12_month;

    #[Required]
    public int $for_the_last_1_month;

    #[Required]
    public int $for_the_last_3_month;

    #[Required]
    public int $for_the_last_6_month;

    #[Required]
    public int $for_the_last_9_month;
}
