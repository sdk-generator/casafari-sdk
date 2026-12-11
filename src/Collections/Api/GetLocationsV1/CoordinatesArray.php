<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api\GetLocationsV1;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\Api\GetLocationsV1\CoordinatesDTO> */
final class CoordinatesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\Api\GetLocationsV1\CoordinatesDTO::class;
}
