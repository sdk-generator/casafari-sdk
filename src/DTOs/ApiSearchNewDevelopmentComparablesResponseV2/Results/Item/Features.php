<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesResponseV2\Results\Item;

use \CasafariSDK\Collections\{
    ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesCharacteristics,
    ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesDirections,
    ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesViews
};
use \CasafariSDK\Enums\ApiSearchNewDevelopmentComparablesResponseV2\Results\Item\{
    FeaturesDirection, FeaturesFloor, FeaturesOrientation, FeaturesView
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?FeaturesDirection $direction;

    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesDirections $directions;

    #[Required, NullableField]
    public ?FeaturesFloor $floor;

    #[Required, NullableField]
    public ?FeaturesOrientation $orientation;

    #[Required, NullableField]
    public ?FeaturesView $view;

    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesViews $views;
}
