<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api\SearchNewDevelopmentComparablesRequestV2;

/**
 * Property characteristics.
 */
final class CharacteristicsDTO extends \SDKGenerator\Runtime\DTO
{
    /**
     * Exclude properties that contain any of these characteristics.
     */
    public \CasafariSDK\Collections\CharacteristicEnumArray $exclude;
    /**
     * Include only properties that have all these characteristics.
     */
    public \CasafariSDK\Collections\CharacteristicEnumArray $must_have;
    /**
     * Include properties that have any of these characteristics.
     */
    public \CasafariSDK\Collections\CharacteristicEnumArray $nice_to_have;

}
