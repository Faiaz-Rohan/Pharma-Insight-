<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Inventory;
use App\Models\MedicalRepresentative;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Territory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class SaleController extends Controller
{
    /**
     * Display the sales list.
     */
    public function index(Request $request)
    {
        $search = trim(
            (string) $request->input('search', '')
        );

        $status = $request->input('status');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $sort = $request->input('sort', 'latest');

        $allowedPerPage = [10, 25, 50, 100];

        $perPage = (int) $request->input(
            'per_page',
            10
        );
        

        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        /*
        |--------------------------------------------------------------------------
        | Base Query
        |--------------------------------------------------------------------------
        */

        $baseQuery = Sale::query()
            ->with([
                'customer.customerType',
                'medicalRepresentative',
                'territory',
            ])
            ->when(
                $search !== '',
                function ($query) use ($search) {
                    $query->where(
                        function ($salesQuery) use ($search) {
                            $salesQuery
                                ->where(
                                    'invoice_no',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhereHas(
                                    'customer',
                                    function ($customerQuery) use ($search) {
                                        $customerQuery
                                            ->where(
                                                'customer_name',
                                                'like',
                                                "%{$search}%"
                                            )
                                            ->orWhere(
                                                'customer_code',
                                                'like',
                                                "%{$search}%"
                                            );
                                    }
                                )
                                ->orWhereHas(
                                    'medicalRepresentative',
                                    function ($mrQuery) use ($search) {
                                        $mrQuery->where(
                                            'name',
                                            'like',
                                            "%{$search}%"
                                        );
                                    }
                                )
                                ->orWhereHas(
                                    'territory',
                                    function ($territoryQuery) use ($search) {
                                        $territoryQuery->where(
                                            'territory_name',
                                            'like',
                                            "%{$search}%"
                                        );
                                    }
                                );
                        }
                    );
                }
            )
            ->when(
                $fromDate,
                function ($query) use ($fromDate) {
                    $query->whereDate(
                        'sale_date',
                        '>=',
                        $fromDate
                    );
                }
            )
            ->when(
                $toDate,
                function ($query) use ($toDate) {
                    $query->whereDate(
                        'sale_date',
                        '<=',
                        $toDate
                    );
                }
            );

        /*
        |--------------------------------------------------------------------------
        | Summary Information
        |--------------------------------------------------------------------------
        */

        $totalInvoices = (clone $baseQuery)->count();

        $filteredRevenue = (float) (clone $baseQuery)
            ->sum('grand_total');

        $paidInvoices = (clone $baseQuery)
            ->where('payment_status', 'Paid')
            ->count();

        $pendingInvoices = (clone $baseQuery)
            ->where('payment_status', 'Pending')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Payment Status Filter
        |--------------------------------------------------------------------------
        */

        $salesQuery = clone $baseQuery;

        if (in_array($status, ['Paid', 'Pending'], true)) {
            $salesQuery->where(
                'payment_status',
                $status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        match ($sort) {
            'oldest' => $salesQuery
                ->orderBy('sale_date')
                ->orderBy('id'),

            'amount_high' => $salesQuery
                ->orderByDesc('grand_total'),

            'amount_low' => $salesQuery
                ->orderBy('grand_total'),

            default => $salesQuery
                ->orderByDesc('sale_date')
                ->orderByDesc('id'),
        };

        $sales = $salesQuery
            ->paginate($perPage)
            ->withQueryString();

        return view(
            'sales.index',
            compact(
                'sales',
                'totalInvoices',
                'filteredRevenue',
                'paidInvoices',
                'pendingInvoices'
            )
        );
    }

    /**
     * Show sale creation form.
     */
    public function create()
    {
        $products = Product::query()
            ->with('inventory')
            ->where('status', 1)
            ->orderBy('product_name')
            ->get();

        $mrs = MedicalRepresentative::query()
            ->orderBy('name')
            ->get();

        $territories = Territory::query()
            ->orderBy('territory_name')
            ->get();

        $customers = Customer::query()
            ->with('customerType')
            ->where('status', 1)
            ->orderBy('customer_name')
            ->get();

        $invoice = $this->generateInvoiceNumber();

        return view(
            'sales.create',
            compact(
                'products',
                'mrs',
                'territories',
                'customers',
                'invoice'
            )
        );
    }

    /**
     * Store sale and reduce inventory stock.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_no' => [
                'required',
                'string',
                'max:50',
                'unique:sales,invoice_no',
            ],

            'customer_id' => [
                'required',
                'exists:customers,id',
            ],

            'medical_representative_id' => [
                'required',
                'exists:medical_representatives,id',
            ],

            'territory_id' => [
                'required',
                'exists:territories,id',
            ],

            'sale_date' => [
                'required',
                'date',
            ],

            'discount' => [
                'required',
                'numeric',
                'min:0',
            ],

            'paid_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'payment_method' => [
                'nullable',
                Rule::in([
                    'Cash',
                    'Card',
                    'Bank Transfer',
                    'Mobile Banking',
                    'Cheque',
                    'Other',
                ]),
            ],

            'due_date' => [
                'nullable',
                'date',
                'after_or_equal:sale_date',
            ],

            'payment_status' => [
                'nullable',
                Rule::in([
                    'Paid',
                    'Partial',
                    'Pending',
                ]),
            ],

            'product_id' => [
                'required',
                'array',
                'min:1',
            ],

            'product_id.*' => [
                'required',
                'distinct',
                'exists:products,id',
            ],

            'quantity' => [
                'required',
                'array',
                'min:1',
            ],

            'quantity.*' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        if (
            count($validated['product_id'])
            !== count($validated['quantity'])
        ) {
            throw ValidationException::withMessages([
                'product_id' =>
                'Product and quantity information is incomplete.',
            ]);
        }

        try {
            $sale = DB::transaction(
                function () use ($validated) {
                    $preparedItems = [];
                    $subtotal = 0.0;

                    /*
                    |--------------------------------------------------------------------------
                    | Validate Products and Inventory
                    |--------------------------------------------------------------------------
                    */

                    foreach (
                        $validated['product_id']
                        as $key => $productId
                    ) {
                        $product = Product::query()
                            ->findOrFail($productId);

                        $inventory = Inventory::query()
                            ->where(
                                'product_id',
                                $productId
                            )
                            ->orderBy('id')
                            ->lockForUpdate()
                            ->first();

                        if (!$inventory) {
                            throw ValidationException::withMessages([
                                "product_id.{$key}" =>
                                "Inventory was not found for {$product->product_name}.",
                            ]);
                        }

                        $quantity = (int)
                        $validated['quantity'][$key];

                        if (
                            (int) $inventory->current_stock
                            < $quantity
                        ) {
                            throw ValidationException::withMessages([
                                "quantity.{$key}" =>
                                "Insufficient stock for {$product->product_name}. Available stock: {$inventory->current_stock}.",
                            ]);
                        }

                        /*
                         * Unit price comes from the products table.
                         * Browser-submitted price is not trusted.
                         */
                        $unitPrice = (float)
                        $product->unit_price;

                        $lineSubtotal = round(
                            $quantity * $unitPrice,
                            2
                        );

                        $preparedItems[] = [
                            'product_id' => $product->id,
                            'quantity' => $quantity,
                            'unit_price' => $unitPrice,
                            'subtotal' => $lineSubtotal,
                            'inventory' => $inventory,
                        ];

                        $subtotal += $lineSubtotal;
                    }

                    $subtotal = round(
                        $subtotal,
                        2
                    );

                    $discount = round(
                        (float) $validated['discount'],
                        2
                    );

                    if ($discount > $subtotal) {
                        throw ValidationException::withMessages([
                            'discount' =>
                            'Discount cannot be greater than the subtotal.',
                        ]);
                    }

                    $grandTotal = round(
                        $subtotal - $discount,
                        2
                    );


                    /*
|--------------------------------------------------------------------------
| Payment Calculation
|--------------------------------------------------------------------------
*/

                    if (
                        array_key_exists('paid_amount', $validated)
                        && $validated['paid_amount'] !== null
                    ) {
                        $paidAmount = round(
                            (float) $validated['paid_amount'],
                            2
                        );
                    } else {
                       
     
                        $paidAmount =
                            ($validated['payment_status'] ?? 'Pending') === 'Paid'
                            ? $grandTotal
                            : 0;
                    }

                    if ($paidAmount > $grandTotal) {
                        throw ValidationException::withMessages([
                            'paid_amount' =>
                            'Paid amount cannot be greater than the grand total.',
                        ]);
                    }

                    $dueAmount = round(
                        $grandTotal - $paidAmount,
                        2
                    );

                    $paymentStatus = match (true) {
                        $paidAmount <= 0 => 'Pending',
                        $dueAmount <= 0 => 'Paid',
                        default => 'Partial',
                    };

                    $paymentMethod =
                        $validated['payment_method'] ?? null;

                    $dueDate =
                        $dueAmount > 0
                        ? ($validated['due_date'] ?? null)
                        : null;

                    /*
                    |--------------------------------------------------------------------------
                    | Create Sale
                    |--------------------------------------------------------------------------
                    */

                    $sale = Sale::create([
                        'invoice_no' =>
                        $validated['invoice_no'],

                        'customer_id' =>
                        $validated['customer_id'],

                        'medical_representative_id' =>
                        $validated['medical_representative_id'],

                        'territory_id' =>
                        $validated['territory_id'],

                        'sale_date' =>
                        $validated['sale_date'],

                        'subtotal' =>
                        $subtotal,

                        'discount' =>
                        $discount,

                        'grand_total' =>
                        $grandTotal,

                        'paid_amount' =>
                        $paidAmount,

                        'payment_status' =>
                        $paymentStatus,

                        'payment_method' =>
                        $paymentMethod,

                        'due_date' =>
                        $dueDate,
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | Create Items and Deduct Stock
                    |--------------------------------------------------------------------------
                    */

                    foreach ($preparedItems as $item) {
                        SaleItem::create([
                            'sale_id' =>
                            $sale->id,

                            'product_id' =>
                            $item['product_id'],

                            'quantity' =>
                            $item['quantity'],

                            'unit_price' =>
                            $item['unit_price'],

                            'subtotal' =>
                            $item['subtotal'],
                        ]);

                        $item['inventory']->current_stock -=
                            $item['quantity'];

                        $item['inventory']->save();
                    }

                    return $sale;
                }
            );

            return redirect()
                ->route(
                    'sales.show',
                    $sale
                )
                ->with(
                    'success',
                    'Sale completed successfully.'
                );
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'store' =>
                    'The sale could not be completed. Please try again.',
                ]);
        }
    }

    /**
     * Display invoice details.
     */
    public function show(Sale $sale)
{
    $sale->load([
        'customer.customerType',
        'items.product',
        'medicalRepresentative',
        'territory',
    ]);

    return view(
        'sales.show',
        compact('sale')
    );
}

    /**
     * Show sale edit form.
     */
public function edit(Sale $sale)
{
    $sale->load([
        'customer',
        'items.product',
        'medicalRepresentative',
        'territory',
    ]);

   
    $customers = Customer::query()
        ->where(function ($query) use ($sale) {
            $query
                ->where('status', 1)
                ->orWhere('id', $sale->customer_id);
        })
        ->orderBy('customer_name')
        ->get();

    $mrs = MedicalRepresentative::query()
        ->orderBy('name')
        ->get();

    $territories = Territory::query()
        ->orderBy('territory_name')
        ->get();

    return view('sales.edit', [
        'sale' => $sale,
        'customers' => $customers,
        'mrs' => $mrs,
        'territories' => $territories,
    ]);
}







//- update-///
public function update(
    Request $request,
    Sale $sale
) {
    $validated = $request->validate([
        'invoice_no' => [
            'required',
            'string',
            'max:50',
            Rule::unique(
                'sales',
                'invoice_no'
            )->ignore($sale->id),
        ],

        'customer_id' => [
            'required',
            'exists:customers,id',
        ],

        'medical_representative_id' => [
            'required',
            'exists:medical_representatives,id',
        ],

        'territory_id' => [
            'required',
            'exists:territories,id',
        ],

        'sale_date' => [
            'required',
            'date',
        ],

        'discount' => [
            'required',
            'numeric',
            'min:0',
        ],

        'paid_amount' => [
            'required',
            'numeric',
            'min:0',
        ],

        'payment_method' => [
            'nullable',
            Rule::in([
                'Cash',
                'Card',
                'Bank Transfer',
                'Mobile Banking',
                'Cheque',
                'Other',
            ]),
        ],

        'due_date' => [
            'nullable',
            'date',
            'after_or_equal:sale_date',
        ],
    ]);

    $sale->load('items');

    $subtotal = round(
        (float) $sale->items->sum(
            function ($item) {
                return
                    (float) $item->quantity
                    * (float) $item->unit_price;
            }
        ),
        2
    );

    $discount = round(
        (float) $validated['discount'],
        2
    );

    if ($discount > $subtotal) {
        throw ValidationException::withMessages([
            'discount' =>
                'Discount cannot be greater than the subtotal.',
        ]);
    }

    $grandTotal = round(
        $subtotal - $discount,
        2
    );

    $paidAmount = round(
        (float) $validated['paid_amount'],
        2
    );

    if ($paidAmount > $grandTotal) {
        throw ValidationException::withMessages([
            'paid_amount' =>
                'Paid amount cannot be greater than the grand total.',
        ]);
    }

    $dueAmount = round(
        $grandTotal - $paidAmount,
        2
    );

    if (
        $paidAmount > 0
        && empty($validated['payment_method'])
    ) {
        throw ValidationException::withMessages([
            'payment_method' =>
                'Payment method is required when an amount is received.',
        ]);
    }

    if (
        $dueAmount > 0
        && empty($validated['due_date'])
    ) {
        throw ValidationException::withMessages([
            'due_date' =>
                'Due date is required when an outstanding amount remains.',
        ]);
    }

    $paymentStatus = match (true) {
        $paidAmount <= 0 => 'Pending',
        $dueAmount <= 0 => 'Paid',
        default => 'Partial',
    };

    $sale->update([
        'invoice_no' =>
            $validated['invoice_no'],

        'customer_id' =>
            $validated['customer_id'],

        'medical_representative_id' =>
            $validated[
                'medical_representative_id'
            ],

        'territory_id' =>
            $validated['territory_id'],

        'sale_date' =>
            $validated['sale_date'],

        'subtotal' =>
            $subtotal,

        'discount' =>
            $discount,

        'grand_total' =>
            $grandTotal,

        'paid_amount' =>
            $paidAmount,

        'payment_status' =>
            $paymentStatus,

        'payment_method' =>
            $paidAmount > 0
                ? $validated['payment_method']
                : null,

        'due_date' =>
            $dueAmount > 0
                ? $validated['due_date']
                : null,
    ]);

    return redirect()
        ->route('sales.show', $sale)
        ->with(
            'success',
            'Sale and payment details updated successfully.'
        );
}
     
     
    public function destroy(Sale $sale)
    {
        try {
            DB::transaction(
                function () use ($sale) {
                    $sale->load('items');

                    foreach ($sale->items as $item) {
                        $inventory = Inventory::query()
                            ->where(
                                'product_id',
                                $item->product_id
                            )
                            ->orderBy('id')
                            ->lockForUpdate()
                            ->first();

                        if (!$inventory) {
                            throw new \RuntimeException(
                                "Inventory was not found for product ID {$item->product_id}."
                            );
                        }

                        $inventory->current_stock +=
                            (int) $item->quantity;

                        $inventory->save();
                    }

                    $sale->items()->delete();
                    $sale->delete();
                }
            );

            return redirect()
                ->route('sales.index')
                ->with(
                    'success',
                    'Sale deleted and stock restored successfully.'
                );
        } catch (Throwable $exception) {
            report($exception);

            return back()->with(
                'error',
                'The sale could not be deleted because its stock could not be restored.'
            );
        }
    }

    /**
     * Generate readable invoice number.
     */
    private function generateInvoiceNumber(): string
    {
        $nextNumber =
            ((int) Sale::max('id')) + 1;

        return
            'INV-'
            . now()->format('Ymd')
            . '-'
            . str_pad(
                (string) $nextNumber,
                4,
                '0',
                STR_PAD_LEFT
            );
    }
}
