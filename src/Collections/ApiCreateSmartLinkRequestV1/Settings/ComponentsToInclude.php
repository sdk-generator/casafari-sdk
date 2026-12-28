<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiCreateSmartLinkRequestV1\Settings;

use \CasafariSDK\Enums\ApiCreateSmartLinkRequestV1\SettingsComponentsToInclude;
use \TypedArray\TypedCollection;

final class ComponentsToInclude extends TypedCollection
{
    protected SettingsComponentsToInclude $type;
}
