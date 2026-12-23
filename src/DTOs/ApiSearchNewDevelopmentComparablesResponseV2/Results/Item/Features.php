<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesResponseV2\Results\Item;

use \CasafariSDK\Collections\{
    ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesCharacteristics,
    ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesDirections,
    ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesViews
};
use \CasafariSDK\Enums\{Direction, Floor, Orientation, View};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?Direction $direction;

    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesDirections $directions;

    #[Required, NullableField]
    public ?Floor $floor;

    #[Required, NullableField]
    public ?Orientation $orientation;

    #[Required, NullableField]
    public ?View $view;

    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2ResultsItemFeaturesViews $views;
}
