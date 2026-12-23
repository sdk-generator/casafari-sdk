<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchRequestV1;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchRequestV1CharacteristicsExclude, ApiPropertiesSearchRequestV1CharacteristicsMustHave
};
use \SDKRuntime\Models\DTO;

final class Characteristics extends DTO
{
    public ApiPropertiesSearchRequestV1CharacteristicsExclude $exclude;

    public ApiPropertiesSearchRequestV1CharacteristicsMustHave $must_have;
}
