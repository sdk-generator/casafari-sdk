<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiSearchComparablesResponseV2ResultsItemFeaturesCharacteristics,
    ApiSearchComparablesResponseV2ResultsItemFeaturesDirections, ApiSearchComparablesResponseV2ResultsItemFeaturesViews
};
use \CasafariSDK\Enums\{
    AlertsApiDirectionEnum, AlertsApiFloorCategoryEnum, AlertsApiOrientationEnum, AlertsApiViewEnum
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesResponseV2ResultsItemFeatures extends DTO
{
    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV2ResultsItemFeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?AlertsApiDirectionEnum $direction;

    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV2ResultsItemFeaturesDirections $directions;

    #[Required, NullableField]
    public ?AlertsApiFloorCategoryEnum $floor;

    #[Required, NullableField]
    public ?AlertsApiOrientationEnum $orientation;

    #[Required, NullableField]
    public ?AlertsApiViewEnum $view;

    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV2ResultsItemFeaturesViews $views;
}
