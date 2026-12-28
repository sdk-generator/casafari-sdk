<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchRequestV2;

use \CasafariSDK\Enums\ApiPropertiesSearchRequestV1SearchOperations;
use \TypedArray\TypedCollection;

final class SearchOperations extends TypedCollection
{
    protected ApiPropertiesSearchRequestV1SearchOperations $type;
}
