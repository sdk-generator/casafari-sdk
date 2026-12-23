<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertyDetailResponseV1;

use \CasafariSDK\Collections\{
    ApiPropertyDetailResponseV1FeaturesCharacteristics, ApiPropertyDetailResponseV1FeaturesDirections,
    ApiPropertyDetailResponseV1FeaturesViews
};
use \CasafariSDK\Enums\ApiPropertyDetailResponseV1\{
    FeaturesDirection, FeaturesFloor, FeaturesOrientation, FeaturesView
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?ApiPropertyDetailResponseV1FeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?FeaturesDirection $direction;

    #[Required, NullableField]
    public ?ApiPropertyDetailResponseV1FeaturesDirections $directions;

    #[Required, NullableField]
    public ?FeaturesFloor $floor;

    #[Required, NullableField]
    public ?FeaturesOrientation $orientation;

    #[Required, NullableField]
    public ?FeaturesView $view;

    #[Required, NullableField]
    public ?ApiPropertyDetailResponseV1FeaturesViews $views;
}
