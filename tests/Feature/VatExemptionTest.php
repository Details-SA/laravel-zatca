<?php

namespace Corecave\Zatca\Tests\Feature;

use Corecave\Zatca\Enums\VatCategory;
use Corecave\Zatca\Enums\VatExemptionReason;
use Corecave\Zatca\Invoice\InvoiceBuilder;
use Corecave\Zatca\Tests\TestCase;
use Corecave\Zatca\Xml\UblGenerator;

class VatExemptionTest extends TestCase
{
    public function test_every_reason_has_a_code_a_text_and_a_category_without_vat(): void
    {
        foreach (VatExemptionReason::cases() as $reason) {
            $this->assertSame($reason, VatExemptionReason::from($reason->value));
            $this->assertNotSame('', $reason->description());
            $this->assertNotSame(VatCategory::STANDARD, $reason->category());
        }
    }

    public function test_the_codes_are_the_ones_zatca_lists(): void
    {
        $this->assertSame('VATEX-SA-29-7', VatExemptionReason::LIFE_INSURANCE->value);
        $this->assertSame('VATEX-SA-30', VatExemptionReason::REAL_ESTATE->value);
        $this->assertSame('VATEX-SA-36', VatExemptionReason::QUALIFYING_METALS->value);
        $this->assertSame('VATEX-SA-EDU', VatExemptionReason::PRIVATE_EDUCATION->value);
        $this->assertSame('VATEX-SA-HEA', VatExemptionReason::PRIVATE_HEALTH->value);
        $this->assertSame('VATEX-SA-MLTRY', VatExemptionReason::MILITARY_GOODS->value);
    }

    public function test_an_exempt_line_is_sent_with_its_category_and_reason(): void
    {
        config()->set('zatca.seller', [
            'name' => 'Office', 'name_ar' => 'مكتب', 'vat_number' => '300000000000003', 'registration_number' => '1010101010',
            'address' => ['street' => 'Olaya', 'building' => '1234', 'city' => 'Riyadh', 'district' => 'Olaya', 'postal_code' => '12345', 'country' => 'SA'],
        ]);

        $invoice = InvoiceBuilder::simplified()
            ->setIcv(1)
            ->setPreviousInvoiceHash('hash')
            ->setInvoiceNumber('INV-1')
            ->setIssueDate(now())
            ->addLineItem([
                'name' => 'Rent', 'quantity' => 1, 'unit_price' => 1000, 'vat_rate' => 0,
                'vat_category' => VatCategory::EXEMPT, 'vat_exemption_reason' => VatExemptionReason::REAL_ESTATE,
            ])
            ->build();

        $xml = $this->app->make(UblGenerator::class)->generate($invoice);

        $this->assertStringNotContainsString('1000000000', $xml, 'A walk-in buyer goes without an ID, not with an invented one.');

        $this->assertStringContainsString('<cbc:TaxExemptionReasonCode>VATEX-SA-30</cbc:TaxExemptionReasonCode>', $xml);
        $this->assertSame(2, preg_match_all('/<cbc:ID[^>]*>E<\/cbc:ID>/', $xml));
        $this->assertStringNotContainsString('>S</cbc:ID>', $xml);
    }
}
