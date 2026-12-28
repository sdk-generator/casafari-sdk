<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchResponseV1;

use \CasafariSDK\Collections\Strings;
use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\RetailData\{FacadeMeasurements, TransferPriceRange};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class RetailData extends DTO
{
    #[Required, NullableField]
    public ?FacadeMeasurements $facade_measurements;

    #[Required, NullableField]
    public ?bool $is_street_level;

    #[Required, NullableField]
    public ?int $number_of_floors;

    #[Required, NullableField]
    public ?int $number_of_premises;

    #[Required, NullableField]
    public ?Strings $possible_business_types;

    #[Required, NullableField]
    public ?TransferPriceRange $transfer_price_range;
}
