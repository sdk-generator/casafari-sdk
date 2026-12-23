<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiSearchComparablesRequestV1CharacteristicsExclude, ApiSearchComparablesRequestV1CharacteristicsMustHave,
    ApiSearchComparablesRequestV1CharacteristicsNiceToHave
};
use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesRequestV1Characteristics extends DTO
{
    public ApiSearchComparablesRequestV1CharacteristicsExclude $exclude;

    public ApiSearchComparablesRequestV1CharacteristicsMustHave $must_have;

    public ApiSearchComparablesRequestV1CharacteristicsNiceToHave $nice_to_have;
}
