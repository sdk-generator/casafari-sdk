<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\ApiTypeAheadV1Typeahead;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiTypeAheadV1 extends DTO
{
    #[Required]
    public ApiTypeAheadV1Typeahead $typeahead;
}
