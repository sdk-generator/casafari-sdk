<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV1RetailDataFacadeMeasurements extends DTO
{
    #[Required, NullableField]
    public ?float $height;

    #[Required, NullableField]
    public ?float $length;

    #[Required, NullableField]
    public ?float $surface;
}
