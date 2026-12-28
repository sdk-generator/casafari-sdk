<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Integers;
use \CasafariSDK\DTOs\ApiCreateSmartLinkRequestV1\{Company, Settings, User};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ApiCreateSmartLinkRequestV1 extends DTO
{
    public Company $company;

    #[Required, Length(min: 1, max: 10)]
    public Integers $primary_listing_ids;

    #[Required]
    public Settings $settings;

    #[Required]
    public User $user;
}
