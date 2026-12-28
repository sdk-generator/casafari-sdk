<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api\V1\Properties\Search\ByPropertyId\Get;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class Response404 extends DTO
{
    public stdClass $errors;
}
