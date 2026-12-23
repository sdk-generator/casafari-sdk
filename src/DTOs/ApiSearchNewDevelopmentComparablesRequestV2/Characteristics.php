<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesRequestV2;

use \CasafariSDK\Collections\{
    ApiSearchNewDevelopmentComparablesRequestV2CharacteristicsExclude,
    ApiSearchNewDevelopmentComparablesRequestV2CharacteristicsMustHave,
    ApiSearchNewDevelopmentComparablesRequestV2CharacteristicsNiceToHave
};
use \SDKRuntime\Models\DTO;

final class Characteristics extends DTO
{
    public ApiSearchNewDevelopmentComparablesRequestV2CharacteristicsExclude $exclude;

    public ApiSearchNewDevelopmentComparablesRequestV2CharacteristicsMustHave $must_have;

    public ApiSearchNewDevelopmentComparablesRequestV2CharacteristicsNiceToHave $nice_to_have;
}
