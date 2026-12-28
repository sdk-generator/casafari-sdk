<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchNewDevelopmentComparablesRequestV2\Characteristics;

use \CasafariSDK\Enums\ApiComparablesPricesRequestV1\CharacteristicsMustHave;
use \TypedArray\TypedCollection;

final class MustHave extends TypedCollection
{
    protected CharacteristicsMustHave $type;
}
