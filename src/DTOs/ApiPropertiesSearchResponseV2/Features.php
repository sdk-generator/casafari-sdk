<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchResponseV2;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchResponseV2FeaturesCharacteristics, ApiPropertiesSearchResponseV2FeaturesDirections,
    ApiPropertiesSearchResponseV2FeaturesViews
};
use \CasafariSDK\Enums\{Direction, Floor, Orientation, View};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV2FeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?Direction $direction;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV2FeaturesDirections $directions;

    #[Required, NullableField]
    public ?Floor $floor;

    #[Required, NullableField]
    public ?Orientation $orientation;

    #[Required, NullableField]
    public ?View $view;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV2FeaturesViews $views;
}
