<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertyDetailResponseV1;

use \CasafariSDK\Collections\{
    ApiPropertyDetailResponseV1FeaturesCharacteristics, ApiPropertyDetailResponseV1FeaturesDirections,
    ApiPropertyDetailResponseV1FeaturesViews
};
use \CasafariSDK\Enums\{Direction, Floor, Orientation, View};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?ApiPropertyDetailResponseV1FeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?Direction $direction;

    #[Required, NullableField]
    public ?ApiPropertyDetailResponseV1FeaturesDirections $directions;

    #[Required, NullableField]
    public ?Floor $floor;

    #[Required, NullableField]
    public ?Orientation $orientation;

    #[Required, NullableField]
    public ?View $view;

    #[Required, NullableField]
    public ?ApiPropertyDetailResponseV1FeaturesViews $views;
}
