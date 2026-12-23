<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiSearchComparablesResponseV1ResultsItemFeaturesCharacteristics,
    ApiSearchComparablesResponseV1ResultsItemFeaturesDirections, ApiSearchComparablesResponseV1ResultsItemFeaturesViews
};
use \CasafariSDK\Enums\{
    AlertsApiDirectionEnum, AlertsApiFloorCategoryEnum, AlertsApiOrientationEnum, AlertsApiViewEnum
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesResponseV1ResultsItemFeatures extends DTO
{
    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV1ResultsItemFeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?AlertsApiDirectionEnum $direction;

    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV1ResultsItemFeaturesDirections $directions;

    #[Required, NullableField]
    public ?AlertsApiFloorCategoryEnum $floor;

    #[Required, NullableField]
    public ?AlertsApiOrientationEnum $orientation;

    #[Required, NullableField]
    public ?AlertsApiViewEnum $view;

    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV1ResultsItemFeaturesViews $views;
}
