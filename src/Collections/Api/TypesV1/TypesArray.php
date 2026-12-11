<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api\TypesV1;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\Api\TypesV1\TypesDTO> */
final class TypesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\Api\TypesV1\TypesDTO::class;
}
