<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api\V1\Valuation\ComparablesPrices\Post;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class Response400 extends DTO
{
    public stdClass $errors;
}
