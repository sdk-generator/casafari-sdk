<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchComparablesResponseV1\Results\Item;

use \CasafariSDK\Collections\{
    ApiSearchComparablesResponseV1ResultsItemFeaturesCharacteristics,
    ApiSearchComparablesResponseV1ResultsItemFeaturesDirections, ApiSearchComparablesResponseV1ResultsItemFeaturesViews
};
use \CasafariSDK\Enums\{Direction, Floor, Orientation, View};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV1ResultsItemFeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?Direction $direction;

    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV1ResultsItemFeaturesDirections $directions;

    #[Required, NullableField]
    public ?Floor $floor;

    #[Required, NullableField]
    public ?Orientation $orientation;

    #[Required, NullableField]
    public ?View $view;

    #[Required, NullableField]
    public ?ApiSearchComparablesResponseV1ResultsItemFeaturesViews $views;
}
