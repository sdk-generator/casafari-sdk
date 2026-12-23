<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class AlertsApiFeedSummarySchema extends DTO
{
    #[Required, Format('date-time')]
    public string $created_at;

    #[Required]
    public string $feed_name;

    #[Required]
    public int $id;

    #[Required, Format('date-time')]
    public string $updated_at;
}
