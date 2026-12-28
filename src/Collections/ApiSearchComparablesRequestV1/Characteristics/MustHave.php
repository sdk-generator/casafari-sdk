<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesRequestV1\Characteristics;

use \CasafariSDK\Enums\ApiComparablesPricesRequestV1\CharacteristicsMustHave;
use \TypedArray\TypedCollection;

final class MustHave extends TypedCollection
{
    protected CharacteristicsMustHave $type;
}
