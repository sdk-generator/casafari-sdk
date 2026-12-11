<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - AlertsApiCharacteristicEnum
 * - ApiAlertDocumentsV1.Features.CharacteristicsItem
 * - ApiAlertsFeedV1.Filter.CharacteristicsItem
 * - ApiAlertsSearchFilterV1.CharacteristicsItem
 * - ApiComparablesPricesRequestV1.Characteristics.ExcludeItem
 * - ApiComparablesPricesRequestV1.Characteristics.Must_haveItem
 * - ApiComparablesPricesRequestV1.Characteristics.Nice_to_haveItem
 * - ApiPropertiesSearchRequestV1.Characteristics.ExcludeItem
 * - ApiPropertiesSearchRequestV1.Characteristics.Must_haveItem
 * - ApiPropertiesSearchRequestV2.Characteristics.ExcludeItem
 * - ApiPropertiesSearchRequestV2.Characteristics.Must_haveItem
 * - ApiPropertiesSearchResponseV1.Features.CharacteristicsItem
 * - and 15 more
 */
enum CharacteristicEnum: string
{
    case AirConditioning = 'air_conditioning';
    case Balcony = 'balcony';
    case BusinessTransfer = 'business_transfer';
    case Elevator = 'elevator';
    case Furniture = 'furniture';
    case Garage = 'garage';
    case Garden = 'garden';
    case LifeAnnuity = 'life_annuity';
    case NoElevator = 'no_elevator';
    case Parking = 'parking';
    case RentalLicense = 'rental_license';
    case RentedOut = 'rented_out';
    case SmokeOutlet = 'smoke_outlet';
    case Storage = 'storage';
    case SwimmingPool = 'swimming_pool';
    case Terrace = 'terrace';
}
