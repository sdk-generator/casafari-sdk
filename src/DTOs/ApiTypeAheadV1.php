<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\ApiTypeAheadV1\Typeahead;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiTypeAheadV1 extends DTO
{
    #[Required]
    public Typeahead $typeahead;
}
