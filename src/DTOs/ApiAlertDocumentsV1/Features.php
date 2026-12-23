<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiAlertDocumentsV1;

use \CasafariSDK\Collections\{
    ApiAlertDocumentsV1FeaturesCharacteristics, ApiAlertDocumentsV1FeaturesDirections, ApiAlertDocumentsV1FeaturesViews
};
use \CasafariSDK\Enums\{Direction, Floor, Orientation, View};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?ApiAlertDocumentsV1FeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?Direction $direction;

    #[Required, NullableField]
    public ?ApiAlertDocumentsV1FeaturesDirections $directions;

    #[Required, NullableField]
    public ?Floor $floor;

    #[Required, NullableField]
    public ?Orientation $orientation;

    #[Required, NullableField]
    public ?View $view;

    #[Required, NullableField]
    public ?ApiAlertDocumentsV1FeaturesViews $views;
}
