<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchRequestV2\Characteristics;

use \CasafariSDK\Enums\ApiPropertiesSearchRequestV2\CharacteristicsMustHave;
use \TypedArray\TypedCollection;

final class MustHave extends TypedCollection
{
    protected CharacteristicsMustHave $type;
}
