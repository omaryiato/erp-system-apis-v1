<?php

declare(strict_types=1);

namespace App\Services\Invoices;

use App\Exceptions\BusinessValidationException;
use App\Models\Invoice;
use App\Repositories\Invoices\InvoiceItemRepository;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

class InvoiceItemService
{
    public function __construct(private InvoiceItemRepository $repository) {}

    /**
     * Round each line subtotal and calculate tax on its discounted amount.
     *
     * @return array{items: list<array>, totals: array<string, string>}
     */
    public function calculate(array $items): array
    {
        $subtotal = BigDecimal::of('0.00');
        $discountTotal = BigDecimal::of('0.00');
        $taxTotal = BigDecimal::of('0.00');
        $rows = [];

        foreach ($items as $index => $item) {
            $quantity = BigDecimal::of((string) $item['quantity'])->toScale(3);
            $price = BigDecimal::of((string) $item['unit_price'])->toScale(2);
            $discount = BigDecimal::of((string) ($item['discount_amount'] ?? 0))->toScale(2);
            $taxRate = BigDecimal::of((string) ($item['tax_rate'] ?? 0))->toScale(2);
            $lineSubtotal = $quantity->multipliedBy($price)->toScale(2, RoundingMode::HalfUp);

            if ($discount->isGreaterThan($lineSubtotal)) {
                throw BusinessValidationException::forField(
                    "items.$index.discount_amount",
                    'business.invoice_discount_exceeds_line',
                );
            }

            $taxableAmount = $lineSubtotal->minus($discount);
            $tax = $taxableAmount->multipliedBy($taxRate)->dividedBy(100, 2, RoundingMode::HalfUp);

            $rows[] = [
                'line_number' => $index + 1,
                'description' => $item['description'],
                'quantity' => (string) $quantity,
                'unit_price' => (string) $price,
                'discount_amount' => (string) $discount,
                'tax_rate' => (string) $taxRate,
                'tax_amount' => (string) $tax,
                'line_total' => (string) $taxableAmount->plus($tax),
            ];

            $subtotal = $subtotal->plus($lineSubtotal);
            $discountTotal = $discountTotal->plus($discount);
            $taxTotal = $taxTotal->plus($tax);
        }

        $grandTotal = $subtotal->minus($discountTotal)->plus($taxTotal);
        $maxMoney = '9999999999999.99';

        // Nonnegative lines mean these aggregate bounds also bound each persisted line amount.
        if ($subtotal->isGreaterThan($maxMoney) || $taxTotal->isGreaterThan($maxMoney)
            || $grandTotal->isGreaterThan($maxMoney)) {
            throw BusinessValidationException::forField('items', 'business.invoice_total_overflow');
        }

        return [
            'items' => $rows,
            'totals' => [
                'subtotal' => (string) $subtotal,
                'discount_total' => (string) $discountTotal,
                'tax_total' => (string) $taxTotal,
                'grand_total' => (string) $grandTotal,
            ],
        ];
    }

    public function insertForInvoice(Invoice $invoice, array $items): void
    {
        $this->repository->insertForInvoice($invoice, $items);
    }

    public function deleteForInvoice(Invoice $invoice): void
    {
        $this->repository->deleteForInvoice($invoice);
    }

    public function existsForInvoice(Invoice $invoice): bool
    {
        return $this->repository->existsForInvoice($invoice);
    }
}
