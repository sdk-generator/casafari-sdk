<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchNewDevelopmentComparablesRequestV2\Characteristics;

use \CasafariSDK\Enums\ApiSearchNewDevelopmentComparablesRequestV2\CharacteristicsExclude;
use \TypedArray\TypedCollection;

final class Exclude extends TypedCollection
{
    protected CharacteristicsExclude $type;
}
