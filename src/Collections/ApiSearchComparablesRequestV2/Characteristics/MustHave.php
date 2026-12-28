<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesRequestV2\Characteristics;

use \CasafariSDK\Enums\ApiSearchComparablesRequestV2\CharacteristicsMustHave;
use \TypedArray\TypedCollection;

final class MustHave extends TypedCollection
{
    protected CharacteristicsMustHave $type;
}
