<?php

declare(strict_types=1);

// The reconciliation check. No framework, no dependencies — just PHP.
//
// It totals each invoice two ways: through the shipped InvoiceTotaller, and
// through an INDEPENDENT integer-cents oracle that lives here (a validation
// harness must not call the code it is checking). If the two disagree, the
// ledger does not reconcile — the Guardrail of doc/bets/0002 is broken.
//
//   php bin/bench.php

require __DIR__ . '/../src/Service/InvoiceTotaller.php';

use App\Service\InvoiceTotaller;

const TAX_RATE = 0.0825; // 8.25%, same rate the service applies

/**
 * An invoice of $n identical line items: $19.99 each, qty 1.
 *
 * @return list<array{unit_price_cents: int, qty: int}>
 */
function invoice(int $n): array
{
    $lines = [];
    for ($i = 0; $i < $n; $i++) {
        $lines[] = ['unit_price_cents' => 1999, 'qty' => 1];
    }

    return $lines;
}

/**
 * The oracle: exact total in integer cents, tax once on the subtotal.
 *
 * @param list<array{unit_price_cents: int, qty: int}> $lines
 */
function oracleCents(array $lines): int
{
    $subtotal = 0;
    foreach ($lines as $line) {
        $subtotal += $line['unit_price_cents'] * $line['qty'];
    }

    return $subtotal + (int) round($subtotal * TAX_RATE);
}

function dollars(float $amount): string
{
    return '$' . number_format($amount, 2);
}

$totaller = new InvoiceTotaller();

echo "             InvoiceTotaller::invoiceTotal()     independent cents oracle\n";
echo "lines        shipped total                       exact total        drift\n";
echo str_repeat('-', 78) . "\n";

$worstDrift = 0.0;
foreach ([3, 100, 10_000, 100_000] as $n) {
    $lines = invoice($n);
    $shipped = $totaller->invoiceTotal($lines);
    $exact = oracleCents($lines) / 100;
    $drift = $shipped - $exact;
    $worstDrift = abs($drift) > abs($worstDrift) ? $drift : $worstDrift;
    printf("%-11s  %-34s  %-16s %s\n",
        number_format($n),
        dollars($shipped),
        dollars($exact),
        sprintf('%+0.2f', $drift),
    );
}

echo "\n";
if (abs($worstDrift) < 0.005) {
    echo "Reconciled. Shipped totals match the oracle to the cent at every scale.\n"
       . "Money stays in integer minor units; tax is applied once. The books balance.\n";
} else {
    printf("NOT RECONCILED. Worst drift %s. Money is held in floats and tax is rounded\n"
         . "per line, so the error compounds — and every gate stayed green.\n"
         . "Only validation against the contract (doc/adr/0002) catches it.\n",
        sprintf('$%+0.2f', $worstDrift));
}
