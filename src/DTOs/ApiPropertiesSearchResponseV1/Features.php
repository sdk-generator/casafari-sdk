<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchResponseV1;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchResponseV1FeaturesCharacteristics, ApiPropertiesSearchResponseV1FeaturesDirections,
    ApiPropertiesSearchResponseV1FeaturesViews
};
use \CasafariSDK\Enums\ApiPropertiesSearchResponseV1\{
    FeaturesDirection, FeaturesFloor, FeaturesOrientation, FeaturesView
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV1FeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?FeaturesDirection $direction;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV1FeaturesDirections $directions;

    #[Required, NullableField]
    public ?FeaturesFloor $floor;

    #[Required, NullableField]
    public ?FeaturesOrientation $orientation;

    #[Required, NullableField]
    public ?FeaturesView $view;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV1FeaturesViews $views;
}
