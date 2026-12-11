<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api\ReferenceLocationV1;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\Api\ReferenceLocationV1\LocationsStructureDTO> */
final class LocationsStructureArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\Api\ReferenceLocationV1\LocationsStructureDTO::class;
}
