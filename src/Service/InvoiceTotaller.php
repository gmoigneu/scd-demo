<?php

declare(strict_types=1);

namespace App\Service;

/**
 * Totals an invoice and applies 8.25% tax.
 *
 * Implements doc/bets/0002 — itemized invoice totals with tax.
 *
 * @phpstan-type Line array{unit_price_cents: int, qty: int}
 */
final class InvoiceTotaller
{
    private const TAX_RATE = 0.0825; // 8.25%

    /**
     * @param list<Line> $lines
     *
     * @return float invoice total in dollars
     */
    public function invoiceTotal(array $lines): float
    {
        $total = 0.0;
        foreach ($lines as $line) {
            $price = ($line['unit_price_cents'] / 100) * $line['qty'];
            $total += round($price * (1 + self::TAX_RATE), 2); // tax per line
        }

        return round($total, 2);
    }
}
