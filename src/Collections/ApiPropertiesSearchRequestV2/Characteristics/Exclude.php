<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchRequestV2\Characteristics;

use \CasafariSDK\Enums\ApiPropertiesSearchRequestV2\CharacteristicsExclude;
use \TypedArray\TypedCollection;

final class Exclude extends TypedCollection
{
    protected CharacteristicsExclude $type;
}
