<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Property type group, as returned by the [GET /api/v1/references/types](/#operation/api__get__v1__references__types) endpoint.
 *
 * Used by:
 * - ApiSearchComparablesResponseV1.ResultsItem.Type_group
 * - ApiSearchComparablesResponseV2.Dvf_resultsItem.Type_group
 * - ApiSearchComparablesResponseV2.ResultsItem.Type_group
 * - ApiSearchNewDevelopmentComparablesResponseV2.Dvf_resultsItem.Type_group
 */
enum TypeGroupEnum: string
{
    case Apartment = 'apartment';
    case House = 'house';
    case Investment = 'investment';
    case Other = 'other';
    case Plot = 'plot';
}
