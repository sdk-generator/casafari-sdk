<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchResponseV2\RetailData;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class FacadeMeasurements extends DTO
{
    #[Required, NullableField]
    public ?float $height;

    #[Required, NullableField]
    public ?float $length;

    #[Required, NullableField]
    public ?float $surface;
}
