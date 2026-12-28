<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Integers;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchByListingIDsRequestV1 extends DTO
{
    #[Required, Length(max: 100)]
    public Integers $listing_ids;
}
