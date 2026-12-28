<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesRequestV2\Characteristics;

use \CasafariSDK\Enums\ApiComparablesPricesRequestV1\CharacteristicsExclude;
use \TypedArray\TypedCollection;

final class Exclude extends TypedCollection
{
    protected CharacteristicsExclude $type;
}
