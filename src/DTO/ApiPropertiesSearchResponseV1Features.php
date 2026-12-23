<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchResponseV1FeaturesCharacteristics, ApiPropertiesSearchResponseV1FeaturesDirections,
    ApiPropertiesSearchResponseV1FeaturesViews
};
use \CasafariSDK\Enums\{
    AlertsApiDirectionEnum, AlertsApiFloorCategoryEnum, AlertsApiOrientationEnum, AlertsApiViewEnum
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV1Features extends DTO
{
    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV1FeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?AlertsApiDirectionEnum $direction;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV1FeaturesDirections $directions;

    #[Required, NullableField]
    public ?AlertsApiFloorCategoryEnum $floor;

    #[Required, NullableField]
    public ?AlertsApiOrientationEnum $orientation;

    #[Required, NullableField]
    public ?AlertsApiViewEnum $view;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV1FeaturesViews $views;
}
