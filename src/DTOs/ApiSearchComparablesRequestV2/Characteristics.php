<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchComparablesRequestV2;

use \CasafariSDK\Collections\{
    ApiSearchComparablesRequestV2CharacteristicsExclude, ApiSearchComparablesRequestV2CharacteristicsMustHave,
    ApiSearchComparablesRequestV2CharacteristicsNiceToHave
};
use \SDKRuntime\Models\DTO;

final class Characteristics extends DTO
{
    public ApiSearchComparablesRequestV2CharacteristicsExclude $exclude;

    public ApiSearchComparablesRequestV2CharacteristicsMustHave $must_have;

    public ApiSearchComparablesRequestV2CharacteristicsNiceToHave $nice_to_have;
}
