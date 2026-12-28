<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiAlertsFeedV1\Filter;

use \CasafariSDK\DTOs\ApiAlertsFeedV1\Filter\CustomLocation\Item;
use \TypedArray\TypedCollection;

final class CustomLocation extends TypedCollection
{
    protected Item $type;
}
