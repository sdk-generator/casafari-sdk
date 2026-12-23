<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Integers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchByListingIDsResponseV1 extends DTO
{
    #[Required]
    public Integers $listing_ids;

    #[Required]
    public int $property_id;
}
