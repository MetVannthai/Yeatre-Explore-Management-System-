<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\User;
use App\Services\InvoiceNumberService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PaginationDemoSeeder extends Seeder
{
    private const CUSTOMER_NAME_PREFIX = 'Pagination Demo Customer ';

    private const INVOICE_NOTES = 'Pagination demo invoice for table testing.';

    public function run(): void
    {
        $createdBy = User::query()->orderBy('id')->first();
        if (! $createdBy) {
            throw new RuntimeException('Create a staff user before seeding pagination demo data.');
        }

        $invoiceNumbers = app(InvoiceNumberService::class);
        $createdInvoices = 0;

        for ($index = 1; $index <= 20; $index++) {
            $name = self::CUSTOMER_NAME_PREFIX.\sprintf('%02d', $index);
            $phone = \sprintf('099900%04d', $index);
            $customer = Customer::withTrashed()->where('phone', $phone)->first();

            if ($customer && $customer->getAttribute('name') !== $name) {
                throw new RuntimeException("Cannot seed {$name}: its demo phone number is already in use.");
            }

            if (! $customer) {
                $customer = Customer::query()->create([
                    'name' => $name,
                    'phone' => $phone,
                    'address' => \sprintf('Pagination Test Address %02d', $index),
                ]);
            } elseif ($customer->trashed()) {
                $customer->restore();
            }

            $existingInvoice = Invoice::withTrashed()
                ->where('customer_id', $customer->getKey())
                ->where('notes', self::INVOICE_NOTES)
                ->first();

            if ($existingInvoice) {
                if ($existingInvoice->trashed()) {
                    $existingInvoice->restore();
                }

                continue;
            }

            $subtotal = 100 + ($index * 10);
            $invoiceDate = today()->subDays(20 - $index);
            $deposit = match ($index % 3) {
                0 => $subtotal,
                1 => 0,
                default => $subtotal / 2,
            };
            $status = match ($index % 3) {
                0 => 'paid',
                1 => 'unpaid',
                default => 'partial',
            };

            DB::transaction(function () use (
                $createdBy,
                $customer,
                $deposit,
                $invoiceDate,
                $invoiceNumbers,
                $name,
                $phone,
                $status,
                $subtotal,
            ): void {
                $invoice = $customer->invoices()->create([
                    'invoice_no' => $invoiceNumbers->nextFor($invoiceDate),
                    'customer_name_snapshot' => $name,
                    'customer_phone_snapshot' => $phone,
                    'customer_address_snapshot' => $customer->getAttribute('address'),
                    'invoice_date' => $invoiceDate,
                    'trip_date' => $invoiceDate->copy()->addDays(30),
                    'subtotal' => $subtotal,
                    'discount_percent' => 0,
                    'discount_amount' => 0,
                    'total_price' => $subtotal,
                    'deposit' => $deposit,
                    'balance_due' => $subtotal - $deposit,
                    'status' => $status,
                    'notes' => self::INVOICE_NOTES,
                    'created_by' => $createdBy->getKey(),
                ]);

                $invoice->items()->create([
                    'description' => 'Pagination test booking '.\sprintf('%02d', (int) substr($phone, -4)),
                    'qty' => 1,
                    'unit_price' => $subtotal,
                    'amount' => $subtotal,
                ]);
            });

            $createdInvoices++;
        }

        $this->command?->info("Pagination demo data ready: {$createdInvoices} invoices created; 20 demo customers are available.");
    }
}
