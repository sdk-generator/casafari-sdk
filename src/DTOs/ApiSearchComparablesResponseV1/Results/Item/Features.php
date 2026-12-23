<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchComparablesResponseV1\Results\Item;

use \CasafariSDK\Collections\{
    ApiSearchComparablesResponseV1ResultsItemFeaturesCharacteristics,
    ApiSearchComparablesResponseV1ResultsItemFeaturesDirections, ApiSearchComparablesResponseV1ResultsItemFeaturesViews
};
use \CasafariSDK\Enums\ApiSearchComparablesResponseV1\Results\Item\{
    FeaturesDirection, FeaturesFloor, FeaturesOrientation, FeaturesView
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV1ResultsItemFeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?FeaturesDirection $direction;

    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV1ResultsItemFeaturesDirections $directions;

    #[Required, NullableField]
    public ?FeaturesFloor $floor;

    #[Required, NullableField]
    public ?FeaturesOrientation $orientation;

    #[Required, NullableField]
    public ?FeaturesView $view;

    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV1ResultsItemFeaturesViews $views;
}
