<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesRequestV1\Characteristics;

use \CasafariSDK\Enums\ApiComparablesPricesRequestV1\CharacteristicsNiceToHave;
use \TypedArray\TypedCollection;

final class NiceToHave extends TypedCollection
{
    protected CharacteristicsNiceToHave $type;
}
