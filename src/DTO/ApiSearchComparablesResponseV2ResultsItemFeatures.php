<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiSearchComparablesResponseV2ResultsItemFeaturesCharacteristics,
    ApiSearchComparablesResponseV2ResultsItemFeaturesDirections, ApiSearchComparablesResponseV2ResultsItemFeaturesViews
};
use \CasafariSDK\Enums\{Direction, Floor, Orientation, View};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesResponseV2ResultsItemFeatures extends DTO
{
    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV2ResultsItemFeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?Direction $direction;

    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV2ResultsItemFeaturesDirections $directions;

    #[Required, NullableField]
    public ?Floor $floor;

    #[Required, NullableField]
    public ?Orientation $orientation;

    #[Required, NullableField]
    public ?View $view;

    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV2ResultsItemFeaturesViews $views;
}
