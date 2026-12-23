<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchResponseV1FeaturesCharacteristics, ApiPropertiesSearchResponseV1FeaturesDirections,
    ApiPropertiesSearchResponseV1FeaturesViews
};
use \CasafariSDK\Enums\{Direction, Floor, Orientation, View};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV1Features extends DTO
{
    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV1FeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?Direction $direction;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV1FeaturesDirections $directions;

    #[Required, NullableField]
    public ?Floor $floor;

    #[Required, NullableField]
    public ?Orientation $orientation;

    #[Required, NullableField]
    public ?View $view;

    #[Required, NullableField]
    public ?ApiPropertiesSearchResponseV1FeaturesViews $views;
}
