<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiAlertDocumentsV1;

use \CasafariSDK\DTOs\ApiAlertDocumentsV1\LocationsStructure\Item;
use \TypedArray\TypedCollection;

final class LocationsStructure extends TypedCollection
{
    protected Item $type;
}
