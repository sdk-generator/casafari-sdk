<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api\TypesV1;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\Api\TypesV1\WithCountriesDTO> */
final class WithCountriesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\Api\TypesV1\WithCountriesDTO::class;
}
