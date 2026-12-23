<?php
declare(strict_types=1);

namespace CasafariSDK\Query;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\QueryParams;

final class ApiGetV1ReferencesLocationsByCoordinatesQuery extends QueryParams
{
    public string $lang;

    #[Required, Range(min: -90.0, max: 90.0)]
    public float $latitude;

    #[Required, Range(min: -180.0, max: 180.0)]
    public float $longitude;
}
