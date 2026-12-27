<?php

namespace Corecave\Zatca\Enums;

/**
 * VAT exemption reason codes, as ZATCA's data dictionary lists them.
 */
enum VatExemptionReason: string
{
    // Zero-rated reasons
    case EXPORT = 'VATEX-SA-32';
    case EXPORT_OF_SERVICES = 'VATEX-SA-33';
    case INTERNATIONAL_TRANSPORT_GOODS = 'VATEX-SA-34-1';
    case INTERNATIONAL_TRANSPORT_PASSENGERS = 'VATEX-SA-34-2';
    case INTERNATIONAL_TRANSPORT_PASSENGER_SERVICES = 'VATEX-SA-34-3';
    case QUALIFYING_MEANS_OF_TRANSPORT = 'VATEX-SA-34-4';
    case INTERNATIONAL_TRANSPORT_SERVICES = 'VATEX-SA-34-5';
    case QUALIFYING_MEDICINES = 'VATEX-SA-35';
    case QUALIFYING_METALS = 'VATEX-SA-36';
    case PRIVATE_EDUCATION = 'VATEX-SA-EDU';
    case PRIVATE_HEALTH = 'VATEX-SA-HEA';
    case MILITARY_GOODS = 'VATEX-SA-MLTRY';

    // Exempt reasons
    case FINANCIAL_SERVICES = 'VATEX-SA-29';
    case LIFE_INSURANCE = 'VATEX-SA-29-7';
    case REAL_ESTATE = 'VATEX-SA-30';

    // Out of scope reasons
    case OUT_OF_SCOPE = 'VATEX-SA-OOS';

    /**
     * ZATCA's own text for the reason; the out-of-scope one is the taxpayer's to word.
     */
    public function description(): string
    {
        return match ($this) {
            self::EXPORT => 'Export of goods',
            self::EXPORT_OF_SERVICES => 'Export of services',
            self::INTERNATIONAL_TRANSPORT_GOODS => 'The international transport of Goods',
            self::INTERNATIONAL_TRANSPORT_PASSENGERS => 'International transport of passengers',
            self::INTERNATIONAL_TRANSPORT_PASSENGER_SERVICES => 'Services directly connected and incidental to a Supply of international passenger transport',
            self::QUALIFYING_MEANS_OF_TRANSPORT => 'Supply of a qualifying means of transport',
            self::INTERNATIONAL_TRANSPORT_SERVICES => 'Any services relating to Goods or passenger transportation, as defined in article twenty five of these Regulations',
            self::QUALIFYING_MEDICINES => 'Medicines and medical equipment',
            self::QUALIFYING_METALS => 'Qualifying metals',
            self::PRIVATE_EDUCATION => 'Private education to citizen',
            self::PRIVATE_HEALTH => 'Private healthcare to citizen',
            self::MILITARY_GOODS => 'Supply of qualified military goods',
            self::FINANCIAL_SERVICES => 'Financial services mentioned in Article 29 of the VAT Regulations',
            self::LIFE_INSURANCE => 'Life insurance services mentioned in Article 29 of the VAT Regulations',
            self::REAL_ESTATE => 'Real estate transactions mentioned in Article 30 of the VAT Regulations',
            self::OUT_OF_SCOPE => 'Not subject to VAT',
        };
    }

    /**
     * Get the VAT category this exemption reason belongs to.
     */
    public function category(): VatCategory
    {
        return match ($this) {
            self::FINANCIAL_SERVICES,
            self::LIFE_INSURANCE,
            self::REAL_ESTATE => VatCategory::EXEMPT,

            self::OUT_OF_SCOPE => VatCategory::OUT_OF_SCOPE,

            default => VatCategory::ZERO_RATED,
        };
    }
}
