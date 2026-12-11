<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api\TypeAheadV1\TypeaheadItem;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\Api\TypeAheadV1\TypeaheadItem\BreadcrumbsDTO> */
final class BreadcrumbsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\Api\TypeAheadV1\TypeaheadItem\BreadcrumbsDTO::class;
}
