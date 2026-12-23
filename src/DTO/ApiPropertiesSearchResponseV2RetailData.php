<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\Strings;
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV2RetailData extends DTO
{
    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV2RetailDataFacadeMeasurements $facade_measurements;

    #[Required, NullableField]
    public ?bool $is_street_level;

    #[Required, NullableField]
    public ?int $number_of_floors;

    #[Required, NullableField]
    public ?int $number_of_premises;

    #[Required, NullableField]
    public ?Strings $possible_business_types;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV2RetailDataTransferPriceRange $transfer_price_range;
}
