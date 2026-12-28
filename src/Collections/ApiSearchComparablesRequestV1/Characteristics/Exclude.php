<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesRequestV1\Characteristics;

use \CasafariSDK\Enums\ApiSearchComparablesRequestV1\CharacteristicsExclude;
use \TypedArray\TypedCollection;

final class Exclude extends TypedCollection
{
    protected CharacteristicsExclude $type;
}
