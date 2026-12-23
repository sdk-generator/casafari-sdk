<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\History;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Format('date')]
    public string $changed_at;

    #[Required]
    public string $rent_currency;

    #[Required]
    public int $rent_price;

    #[Required]
    public string $sale_currency;

    #[Required]
    public int $sale_price;
}
