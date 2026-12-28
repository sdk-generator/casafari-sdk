<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesRequestV2\Characteristics;

use \CasafariSDK\Enums\ApiSearchComparablesRequestV2\CharacteristicsNiceToHave;
use \TypedArray\TypedCollection;

final class NiceToHave extends TypedCollection
{
    protected CharacteristicsNiceToHave $type;
}
