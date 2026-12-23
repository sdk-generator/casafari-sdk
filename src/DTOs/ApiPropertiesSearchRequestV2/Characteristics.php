<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchRequestV2;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchRequestV2CharacteristicsExclude, ApiPropertiesSearchRequestV2CharacteristicsMustHave
};
use \SDKRuntime\Models\DTO;

final class Characteristics extends DTO
{
    public ApiPropertiesSearchRequestV2CharacteristicsExclude $exclude;

    public ApiPropertiesSearchRequestV2CharacteristicsMustHave $must_have;
}
