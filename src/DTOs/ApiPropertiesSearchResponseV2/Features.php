<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchResponseV2;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchResponseV2FeaturesCharacteristics, ApiPropertiesSearchResponseV2FeaturesDirections,
    ApiPropertiesSearchResponseV2FeaturesViews
};
use \CasafariSDK\Enums\ApiPropertiesSearchResponseV2\{
    FeaturesDirection, FeaturesFloor, FeaturesOrientation, FeaturesView
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV2FeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?FeaturesDirection $direction;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV2FeaturesDirections $directions;

    #[Required, NullableField]
    public ?FeaturesFloor $floor;

    #[Required, NullableField]
    public ?FeaturesOrientation $orientation;

    #[Required, NullableField]
    public ?FeaturesView $view;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV2FeaturesViews $views;
}
