<?php

namespace Database\Seeders;

use App\Models\MedicalRepresentative;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Territory;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class SalesSeeder extends Seeder
{
    /**
     * Generate one year of demo sales using
     * existing products, MRs and territories.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Existing Master Data
        |--------------------------------------------------------------------------
        */

        $products = Product::query()
            ->where('status', 1)
            ->whereNotNull('unit_price')
            ->where('unit_price', '>', 0)
            ->select(
                'id',
                'product_name',
                'unit_price'
            )
            ->get();

        $mrs = MedicalRepresentative::query()
            ->select('id')
            ->get();

        $territories = Territory::query()
            ->select('id')
            ->get();

        if ($products->isEmpty()) {
            throw new RuntimeException(
                'No active products with valid prices were found.'
            );
        }

        if ($mrs->isEmpty()) {
            throw new RuntimeException(
                'No Medical Representatives were found.'
            );
        }

        if ($territories->isEmpty()) {
            throw new RuntimeException(
                'No Territories were found.'
            );
        }

        $createdSales = 0;
        $createdItems = 0;

        DB::transaction(function () use (
            $products,
            $mrs,
            $territories,
            &$createdSales,
            &$createdItems
        ) {
            /*
            |--------------------------------------------------------------------------
            | Delete Only Previously Generated Demo Sales
            |--------------------------------------------------------------------------
            */

            $oldDemoSaleIds = Sale::query()
                ->where(
                    'invoice_no',
                    'like',
                    'DEMO-%'
                )
                ->pluck('id');

            if ($oldDemoSaleIds->isNotEmpty()) {
                SaleItem::query()
                    ->whereIn(
                        'sale_id',
                        $oldDemoSaleIds
                    )
                    ->delete();

                Sale::query()
                    ->whereIn(
                        'id',
                        $oldDemoSaleIds
                    )
                    ->delete();
            }

            $invoiceSequence = 1;

            /*
            |--------------------------------------------------------------------------
            | Generate Data for Last 12 Months
            |--------------------------------------------------------------------------
            */

            for (
                $monthOffset = 11;
                $monthOffset >= 0;
                $monthOffset--
            ) {
                $month = now()->subMonths(
                    $monthOffset
                );

                $monthStart = $month
                    ->copy()
                    ->startOfMonth()
                    ->startOfDay();

                $monthEnd = $month->isSameMonth(now())
                    ? now()
                    : $month
                        ->copy()
                        ->endOfMonth()
                        ->endOfDay();

                /*
                 * 18–30 sales per month.
                 * Around 216–360 sales in one year.
                 */
                $monthlySalesCount = random_int(
                    18,
                    30
                );

                for (
                    $saleNumber = 1;
                    $saleNumber <= $monthlySalesCount;
                    $saleNumber++
                ) {
                    /*
                    |--------------------------------------------------------------------------
                    | Random Date Within the Month
                    |--------------------------------------------------------------------------
                    */

                    $saleTimestamp = random_int(
                        $monthStart->timestamp,
                        $monthEnd->timestamp
                    );

                    $saleDate = Carbon::createFromTimestamp(
                        $saleTimestamp
                    );

                    $mr = $mrs->random();

                    $territory = $territories->random();

                    /*
                    |--------------------------------------------------------------------------
                    | Select 1–4 Existing Products
                    |--------------------------------------------------------------------------
                    */

                    $maximumItems = min(
                        4,
                        $products->count()
                    );

                    $itemCount = random_int(
                        1,
                        $maximumItems
                    );

                    $selectedProducts = $products
                        ->shuffle()
                        ->take($itemCount);

                    $items = [];

                    $subtotal = 0;

                    foreach (
                        $selectedProducts as $product
                    ) {
                        $quantity = random_int(
                            1,
                            8
                        );

                        $unitPrice = (float)
                            $product->unit_price;

                        $lineSubtotal = round(
                            $quantity * $unitPrice,
                            2
                        );

                        $subtotal += $lineSubtotal;

                        $items[] = [
                            'product_id' =>
                                $product->id,

                            'quantity' =>
                                $quantity,

                            'unit_price' =>
                                $unitPrice,

                            'subtotal' =>
                                $lineSubtotal,
                        ];
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Realistic Discount
                    |--------------------------------------------------------------------------
                    */

                    $discountRates = [
                        0,
                        0,
                        0,
                        2,
                        5,
                        5,
                        10,
                    ];

                    $discountRate =
                        $discountRates[
                            array_rand($discountRates)
                        ];

                    $discount = round(
                        $subtotal
                        * ($discountRate / 100),
                        2
                    );

                    $grandTotal = round(
                        $subtotal - $discount,
                        2
                    );

                    /*
                     * Approximately 80% Paid,
                     * 20% Pending.
                     */
                    $paymentStatus =
                        random_int(1, 100) <= 80
                            ? 'Paid'
                            : 'Pending';

                    $invoiceNumber = sprintf(
                        'DEMO-%s-%05d',
                        $saleDate->format('Ymd'),
                        $invoiceSequence
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Insert Sale
                    |--------------------------------------------------------------------------
                    */

                    $saleData = [
                        'invoice_no' =>
                            $invoiceNumber,

                        'medical_representative_id' =>
                            $mr->id,

                        'territory_id' =>
                            $territory->id,

                        'sale_date' =>
                            $saleDate->toDateString(),

                        'subtotal' =>
                            round($subtotal, 2),

                        'discount' =>
                            $discount,

                        'grand_total' =>
                            $grandTotal,

                        'payment_status' =>
                            $paymentStatus,
                    ];

                    if (
                        Schema::hasColumn(
                            'sales',
                            'total_amount'
                        )
                    ) {
                        $saleData['total_amount'] =
                            $grandTotal;
                    }

                    if (
                        Schema::hasColumn(
                            'sales',
                            'created_at'
                        )
                    ) {
                        $saleData['created_at'] =
                            $saleDate;

                        $saleData['updated_at'] =
                            $saleDate;
                    }

                    $saleId = DB::table('sales')
                        ->insertGetId($saleData);

                    /*
                    |--------------------------------------------------------------------------
                    | Insert Sale Items
                    |--------------------------------------------------------------------------
                    */

                    foreach ($items as $item) {
                        $saleItemData = [
                            'sale_id' =>
                                $saleId,

                            'product_id' =>
                                $item['product_id'],

                            'quantity' =>
                                $item['quantity'],

                            'unit_price' =>
                                $item['unit_price'],

                            'subtotal' =>
                                $item['subtotal'],
                        ];

                        if (
                            Schema::hasColumn(
                                'sale_items',
                                'created_at'
                            )
                        ) {
                            $saleItemData['created_at'] =
                                $saleDate;

                            $saleItemData['updated_at'] =
                                $saleDate;
                        }

                        DB::table('sale_items')
                            ->insert($saleItemData);

                        $createdItems++;
                    }

                    $createdSales++;
                    $invoiceSequence++;
                }
            }
        });

        $this->command?->info(
            "{$createdSales} demo sales created successfully."
        );

        $this->command?->info(
            "{$createdItems} demo sale items created successfully."
        );
    }
}