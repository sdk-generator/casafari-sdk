<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchResponseV2FeaturesCharacteristics, ApiPropertiesSearchResponseV2FeaturesDirections,
    ApiPropertiesSearchResponseV2FeaturesViews
};
use \CasafariSDK\Enums\{
    AlertsApiDirectionEnum, AlertsApiFloorCategoryEnum, AlertsApiOrientationEnum, AlertsApiViewEnum
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV2Features extends DTO
{
    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV2FeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?AlertsApiDirectionEnum $direction;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV2FeaturesDirections $directions;

    #[Required, NullableField]
    public ?AlertsApiFloorCategoryEnum $floor;

    #[Required, NullableField]
    public ?AlertsApiOrientationEnum $orientation;

    #[Required, NullableField]
    public ?AlertsApiViewEnum $view;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV2FeaturesViews $views;
}
