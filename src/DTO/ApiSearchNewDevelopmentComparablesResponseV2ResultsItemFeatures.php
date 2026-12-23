<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesCharacteristics,
    ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesDirections,
    ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesViews
};
use \CasafariSDK\Enums\{
    AlertsApiDirectionEnum, AlertsApiFloorCategoryEnum, AlertsApiOrientationEnum, AlertsApiViewEnum
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeatures extends DTO
{
    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?AlertsApiDirectionEnum $direction;

    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesDirections $directions;

    #[Required, NullableField]
    public ?AlertsApiFloorCategoryEnum $floor;

    #[Required, NullableField]
    public ?AlertsApiOrientationEnum $orientation;

    #[Required, NullableField]
    public ?AlertsApiViewEnum $view;

    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesViews $views;
}
