<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\CountryCode;

/**
 * Country code following the ISO 3166-1 alpha-2 rules.
 *
 * Used by:
 * - ApiComparablesPricesRequestV1.Location_boundary.Circle.Target_point.Cadastral_reference.Country_code
 * - ApiComparablesPricesRequestV1.Target_point.Cadastral_reference.Country_code
 * - ApiPropertiesSearchRequestV1.Custom_location_boundary.Circle.Target_point.Cadastral_reference.Country_code
 * - ApiPropertiesSearchRequestV2.Custom_location_boundary.Circle.Target_point.Cadastral_reference.Country_code
 * - ApiSearchComparablesRequestV1.Location_boundary.Circle.Target_point.Cadastral_reference.Country_code
 * - ApiSearchComparablesRequestV1.Target_point.Cadastral_reference.Country_code
 * - ApiSearchComparablesRequestV2.Location_boundary.Circle.Target_point.Cadastral_reference.Country_code
 * - ApiSearchComparablesRequestV2.Target_point.Cadastral_reference.Country_code
 * - ApiSearchNewDevelopmentComparablesRequestV2.Location_boundary.Circle.Target_point.Cadastral_reference.Country_code
 */
enum CadastralReferenceEnum: string
{
    case ES = 'ES';
}
