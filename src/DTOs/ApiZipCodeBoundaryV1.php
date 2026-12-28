<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\ApiZipCodeBoundaryV1\Boundary;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiZipCodeBoundaryV1 extends DTO
{
    #[Required]
    public Boundary $boundary;

    #[Required]
    public string $zip_code;
}
