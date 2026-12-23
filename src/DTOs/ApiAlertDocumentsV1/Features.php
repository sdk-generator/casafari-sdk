<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiAlertDocumentsV1;

use \CasafariSDK\Collections\{
    ApiAlertDocumentsV1FeaturesCharacteristics, ApiAlertDocumentsV1FeaturesDirections, ApiAlertDocumentsV1FeaturesViews
};
use \CasafariSDK\Enums\ApiAlertDocumentsV1\{FeaturesDirection, FeaturesFloor, FeaturesOrientation, FeaturesView};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?ApiAlertDocumentsV1FeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?FeaturesDirection $direction;

    #[Required, NullableField]
    public ?ApiAlertDocumentsV1FeaturesDirections $directions;

    #[Required, NullableField]
    public ?FeaturesFloor $floor;

    #[Required, NullableField]
    public ?FeaturesOrientation $orientation;

    #[Required, NullableField]
    public ?FeaturesView $view;

    #[Required, NullableField]
    public ?ApiAlertDocumentsV1FeaturesViews $views;
}
