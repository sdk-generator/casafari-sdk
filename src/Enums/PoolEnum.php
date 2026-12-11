<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Comparables pool of the unit: `same_project` for the other units of the target unit project, `new_development` for units of other projects.
 *
 * Used by:
 * - ApiSearchNewDevelopmentComparablesResponseV2.ResultsItem.Pool
 */
enum PoolEnum: string
{
    case NewDevelopment = 'new_development';
    case SameProject = 'same_project';
}
