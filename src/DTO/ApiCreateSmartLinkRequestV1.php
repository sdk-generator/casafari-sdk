<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\Integers;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ApiCreateSmartLinkRequestV1 extends DTO
{
    public ApiCreateSmartLinkRequestV1Company $company;

    #[Required, Items(min: 1, max: 10)]
    public Integers $primary_listing_ids;

    #[Required]
    public ApiCreateSmartLinkRequestV1Settings $settings;

    #[Required]
    public ApiCreateSmartLinkRequestV1User $user;
}
