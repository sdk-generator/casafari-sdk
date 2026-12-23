<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{Format, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV2ListingsItemContactsInfo extends DTO
{
    #[Required, Format('email'), NullableField]
    public ?string $email;

    #[Required, NullableField]
    public ?string $name;

    #[Required, NullableField]
    public ?string $phone;
}
