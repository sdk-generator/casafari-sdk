<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Integers;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchByListingIDsRequestV1 extends DTO
{
    #[Required, Items(max: 100)]
    public Integers $listing_ids;
}
