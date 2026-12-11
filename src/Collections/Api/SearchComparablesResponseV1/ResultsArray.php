<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api\SearchComparablesResponseV1;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\Api\SearchComparablesResponseV1\ResultsDTO> */
final class ResultsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\Api\SearchComparablesResponseV1\ResultsDTO::class;
}
