<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchComparablesResponseV2\Results\Item;

use \CasafariSDK\Collections\{
    ApiSearchComparablesResponseV2ResultsItemFeaturesCharacteristics,
    ApiSearchComparablesResponseV2ResultsItemFeaturesDirections, ApiSearchComparablesResponseV2ResultsItemFeaturesViews
};
use \CasafariSDK\Enums\ApiSearchComparablesResponseV2\Results\Item\{
    FeaturesDirection, FeaturesFloor, FeaturesOrientation, FeaturesView
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV2ResultsItemFeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?FeaturesDirection $direction;

    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV2ResultsItemFeaturesDirections $directions;

    #[Required, NullableField]
    public ?FeaturesFloor $floor;

    #[Required, NullableField]
    public ?FeaturesOrientation $orientation;

    #[Required, NullableField]
    public ?FeaturesView $view;

    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV2ResultsItemFeaturesViews $views;
}
