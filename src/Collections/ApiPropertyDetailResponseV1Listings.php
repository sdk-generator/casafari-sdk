<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTO\ApiPropertyDetailResponseV1ListingsItem;
use \TypedArray\TypedCollection;

final class ApiPropertyDetailResponseV1Listings extends TypedCollection
{
    protected ApiPropertyDetailResponseV1ListingsItem $type;
}
