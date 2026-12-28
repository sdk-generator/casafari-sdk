<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesResponseV2\Results\Item;

use \CasafariSDK\Collections\ApiSearchNewDevelopmentComparablesResponseV2\Results\Item\Features\{
    Characteristics, Directions, Views
};
use \CasafariSDK\Enums\{
    ApiAlertsSearchFilterV1Direction, ApiAlertsSearchFilterV1Floor, ApiAlertsSearchFilterV1Orientation,
    ApiAlertsSearchFilterV1View
};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    #[Required, NullableField]
    public ?Characteristics $characteristics;

    #[Required, NullableField]
    public ?ApiAlertsSearchFilterV1Direction $direction;

    #[Required, NullableField]
    public ?Directions $directions;

    #[Required, NullableField]
    public ?ApiAlertsSearchFilterV1Floor $floor;

    #[Required, NullableField]
    public ?ApiAlertsSearchFilterV1Orientation $orientation;

    #[Required, NullableField]
    public ?ApiAlertsSearchFilterV1View $view;

    #[Required, NullableField]
    public ?Views $views;
}
