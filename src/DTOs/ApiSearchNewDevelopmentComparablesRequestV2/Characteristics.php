<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesRequestV2;

use \CasafariSDK\Collections\ApiSearchNewDevelopmentComparablesRequestV2\Characteristics\{
    Exclude, MustHave, NiceToHave
};
use \SDKRuntime\Models\DTO;

final class Characteristics extends DTO
{
    public Exclude $exclude;

    public MustHave $must_have;

    public NiceToHave $nice_to_have;
}
