<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Listing property type, as returned by the [GET /api/v1/references/types](/#operation/api__get__v1__references__types) endpoint.
 *
 * Used by:
 * - ApiAlertDocumentsV1.Type
 * - ApiAlertsFeedV1.Filter.TypesItem
 * - ApiAlertsSearchFilterV1.TypesItem
 * - ApiComparablesPricesRequestV1.Comparables_type
 * - ApiComparablesPricesRequestV1.Comparables_typesItem
 * - ApiPropertiesSearchRequestV1.Property_typesItem
 * - ApiPropertiesSearchRequestV1.TypesItem
 * - ApiPropertiesSearchRequestV2.Property_typesItem
 * - ApiPropertiesSearchRequestV2.TypesItem
 * - ApiPropertiesSearchResponseV1.Type
 * - ApiPropertiesSearchResponseV2.Type
 * - ApiPropertyDetailResponseV1.Type
 * - and 13 more
 */
enum TypeEnum: string
{
    case Apartment = 'apartment';
    case ApartmentBuilding = 'apartment_building';
    case Bungalow = 'bungalow';
    case Chalet = 'chalet';
    case CountryEstate = 'country_estate';
    case CountryHouse = 'country_house';
    case Dachgeschosswohnung = 'dachgeschosswohnung';
    case Duplex = 'duplex';
    case Einfamilienhaus = 'einfamilienhaus';
    case Erdgeschosswohnung = 'erdgeschosswohnung';
    case Etagenwohnung = 'etagenwohnung';
    case FamilyHouse = 'family_house';
    case Garage = 'garage';
    case Hotel = 'hotel';
    case House = 'house';
    case Industrial = 'industrial';
    case LandwirtschaftlicheBetriebe = 'landwirtschaftliche_betriebe';
    case MixUseBuilding = 'mix_use_building';
    case Office = 'office';
    case OfficeBuilding = 'office_building';
    case Other = 'other';
    case OtherCommercial = 'other_commercial';
    case Palace = 'palace';
    case Parking = 'parking';
    case Penthouse = 'penthouse';
    case Plot = 'plot';
    case Reihenendhaus = 'reihenendhaus';
    case Reihenhaus = 'reihenhaus';
    case Reihenmittelhaus = 'reihenmittelhaus';
    case Restaurant = 'restaurant';
    case Retail = 'retail';
    case Room = 'room';
    case RuralPlot = 'rural_plot';
    case Studio = 'studio';
    case Townhouse = 'townhouse';
    case UrbanPlot = 'urban_plot';
    case Villa = 'villa';
    case Warehouse = 'warehouse';
    case Werkstatt = 'werkstatt';
    case Zweifamilienhaus = 'zweifamilienhaus';
}
