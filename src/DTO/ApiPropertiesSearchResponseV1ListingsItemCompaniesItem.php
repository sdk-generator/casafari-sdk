<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV1ListingsItemCompaniesItem extends DTO
{
    #[Required]
    public bool $casafari_connect_on;

    #[Required]
    public string $name;
}
