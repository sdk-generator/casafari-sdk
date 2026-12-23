<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\ApiZipCodeBoundaryV1Boundary;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiZipCodeBoundaryV1 extends DTO
{
    #[Required]
    public ApiZipCodeBoundaryV1Boundary $boundary;

    #[Required]
    public string $zip_code;
}
