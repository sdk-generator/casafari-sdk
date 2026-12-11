<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api\LocationsV1;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\Api\LocationsV1\LocationsDTO> */
final class LocationsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\Api\LocationsV1\LocationsDTO::class;
}
