<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiAlertDocumentsV1FeaturesCharacteristics, ApiAlertDocumentsV1FeaturesDirections, ApiAlertDocumentsV1FeaturesViews
};
use \CasafariSDK\Enums\{
    AlertsApiDirectionEnum, AlertsApiFloorCategoryEnum, AlertsApiOrientationEnum, AlertsApiViewEnum
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiAlertDocumentsV1Features extends DTO
{
    #[Required, NullableField]
    public ?ApiAlertDocumentsV1FeaturesCharacteristics $characteristics;

    #[Required, NullableField]
    public ?AlertsApiDirectionEnum $direction;

    #[Required, NullableField]
    public ?ApiAlertDocumentsV1FeaturesDirections $directions;

    #[Required, NullableField]
    public ?AlertsApiFloorCategoryEnum $floor;

    #[Required, NullableField]
    public ?AlertsApiOrientationEnum $orientation;

    #[Required, NullableField]
    public ?AlertsApiViewEnum $view;

    #[Required, NullableField]
    public ?ApiAlertDocumentsV1FeaturesViews $views;
}
