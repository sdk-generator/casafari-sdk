<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchRequestV1;

use \CasafariSDK\Collections\ApiPropertiesSearchRequestV1\Characteristics\{Exclude, MustHave};
use \SDKRuntime\Models\DTO;

final class Characteristics extends DTO
{
    public Exclude $exclude;

    public MustHave $must_have;
}
