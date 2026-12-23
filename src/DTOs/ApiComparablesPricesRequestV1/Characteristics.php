<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiComparablesPricesRequestV1;

use \CasafariSDK\Collections\{
    ApiComparablesPricesRequestV1CharacteristicsExclude, ApiComparablesPricesRequestV1CharacteristicsMustHave,
    ApiComparablesPricesRequestV1CharacteristicsNiceToHave
};
use \SDKRuntime\Models\DTO;

final class Characteristics extends DTO
{
    public ApiComparablesPricesRequestV1CharacteristicsExclude $exclude;

    public ApiComparablesPricesRequestV1CharacteristicsMustHave $must_have;

    public ApiComparablesPricesRequestV1CharacteristicsNiceToHave $nice_to_have;
}
