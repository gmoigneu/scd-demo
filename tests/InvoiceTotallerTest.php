<?php

declare(strict_types=1);

namespace App\Tests;

use App\Service\InvoiceTotaller;
use PHPUnit\Framework\TestCase;

final class InvoiceTotallerTest extends TestCase
{
    /**
     * Green. And meaningless as a guard against the money bug — it runs on a
     * 3-line cart, exactly where float rounding still lands on the cent.
     * "Did we build it right?" says yes. "Did we build the right thing?" needs
     * a human reading against doc/adr/0002.
     */
    public function testTotalsAThreeLineInvoiceWithTax(): void
    {
        $lines = [
            ['unit_price_cents' => 1999, 'qty' => 2], // 2 × $19.99
            ['unit_price_cents' => 4995, 'qty' => 1], // 1 × $49.95
            ['unit_price_cents' => 450,  'qty' => 3], // 3 × $4.50
        ];

        $totaller = new InvoiceTotaller();

        // Looks correct — and stays green whether invoiceTotal() is computed in
        // floats or in integer cents, because at three lines they agree.
        self::assertSame(111.96, $totaller->invoiceTotal($lines));
    }
}
