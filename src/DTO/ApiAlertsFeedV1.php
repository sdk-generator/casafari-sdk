<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class ApiAlertsFeedV1 extends DTO
{
    #[Required]
    public ApiAlertsFeedV1Filter $filter;

    #[ResponseOnly]
    public int $id;

    #[Required, Length(max: 200)]
    public string $name;

    #[ResponseOnly]
    public string $user;
}
