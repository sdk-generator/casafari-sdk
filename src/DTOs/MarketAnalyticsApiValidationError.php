<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \stdClass;
use \CasafariSDK\Collections\MarketAnalyticsApiValidationError\Loc;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiValidationError extends DTO
{
    public stdClass $ctx;

    public mixed $input;

    #[Required]
    public Loc $loc;

    #[Required]
    public string $msg;

    #[Required]
    public string $type;
}
