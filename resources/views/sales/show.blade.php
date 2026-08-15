<x-app-layout>

@php
    $paymentStatus = strtolower(
        $sale->payment_status ?? 'pending'
    );

    $paymentStatusClass = match ($paymentStatus) {
        'paid' => 'sale-invoice-status-paid',

        'partial',
        'partially paid' => 'sale-invoice-status-partial',

        default => 'sale-invoice-status-pending',
    };

    $customer = $sale->customer;

    $customerType =
        $customer?->customerType?->name
        ?? $customer?->customerType?->type_name
        ?? $customer?->customerType?->customer_type
        ?? null;
@endphp

<div class="sale-invoice-page">

    {{-- Toolbar --}}
    <div class="sale-invoice-toolbar">

        <a
            href="{{ route('sales.index') }}"
            class="sale-invoice-back"
        >
            <i class="bi bi-arrow-left"></i>
            Back to Sales
        </a>

        <button
            type="button"
            class="sale-invoice-print"
            onclick="window.print()"
        >
            <i class="bi bi-printer"></i>
            Print Invoice
        </button>

    </div>

    {{-- Invoice Card --}}
    <article class="sale-invoice-card">

        {{-- Invoice Header --}}
        <header class="sale-invoice-header">

            <div class="sale-invoice-brand">

                <div class="sale-invoice-brand-icon">
                    <i class="bi bi-capsule-pill"></i>
                </div>

                <div>
                    <h2>
                        {{ config('app.name', 'PharmaInsight') }}
                    </h2>

                    <p>
                        Pharmaceutical Sales Invoice
                    </p>
                </div>

            </div>

            <div class="sale-invoice-number">

                <small>
                    Invoice Number
                </small>

                <h3>
                    {{ $sale->invoice_no }}
                </h3>

                <p>
                    <i class="bi bi-calendar3"></i>

                    {{
                        \Carbon\Carbon::parse(
                            $sale->sale_date
                        )->format('d M Y')
                    }}
                </p>

            </div>

        </header>

        {{-- Invoice Body --}}
        <div class="sale-invoice-body">

            {{-- Invoice Information --}}
            <section class="sale-invoice-info-grid">

                {{-- Customer --}}
                <div class="sale-invoice-info-card">

                    <span>
                        <i class="bi bi-building"></i>
                        Customer
                    </span>

                    <strong>
                        {{
                            $customer?->customer_name
                            ?? 'Customer not assigned'
                        }}
                    </strong>

                    <small class="sale-invoice-info-meta">

                        {{
                            $customer?->customer_code
                            ?? 'Legacy sale'
                        }}

                        @if($customer?->phone_number)
                            · {{ $customer->phone_number }}
                        @endif

                    </small>

                    @if($customerType)
                        <small class="sale-invoice-info-meta">
                            {{ $customerType }}
                        </small>
                    @endif

                </div>

                {{-- Sale Date --}}
                <div class="sale-invoice-info-card">

                    <span>
                        <i class="bi bi-calendar-check"></i>
                        Sale Date
                    </span>

                    <strong>
                        {{
                            \Carbon\Carbon::parse(
                                $sale->sale_date
                            )->format('d M Y')
                        }}
                    </strong>

                    <small class="sale-invoice-info-meta">
                        {{
                            \Carbon\Carbon::parse(
                                $sale->sale_date
                            )->format('l')
                        }}
                    </small>

                </div>

                {{-- Medical Representative --}}
                <div class="sale-invoice-info-card">

                    <span>
                        <i class="bi bi-person-badge"></i>
                        Medical Representative
                    </span>

                    <strong>
                        {{
                            $sale->medicalRepresentative->name
                            ?? 'Not assigned'
                        }}
                    </strong>

                    <small class="sale-invoice-info-meta">
                        Sales Representative
                    </small>

                </div>

                {{-- Territory --}}
                <div class="sale-invoice-info-card">

                    <span>
                        <i class="bi bi-geo-alt"></i>
                        Territory
                    </span>

                    <strong>
                        {{
                            $sale->territory->territory_name
                            ?? 'Not assigned'
                        }}
                    </strong>

                    <small class="sale-invoice-info-meta">
                        Sales Territory
                    </small>

                </div>

            </section>

            {{-- Product Table --}}
            <div class="sale-invoice-table-card">

                <div class="sale-invoice-table-wrapper">

                    <table class="sale-invoice-table">

                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Product</th>
                                <th>Strength</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($sale->items as $key => $item)

                                <tr>

                                    <td>
                                        {{ $key + 1 }}
                                    </td>

                                    <td class="sale-invoice-product">
                                        {{
                                            $item->product->product_name
                                            ?? 'N/A'
                                        }}
                                    </td>

                                    <td>
                                        {{
                                            $item->product->strength
                                            ?? 'N/A'
                                        }}
                                    </td>

                                    <td>
                                        {{
                                            number_format(
                                                $item->quantity
                                            )
                                        }}
                                    </td>

                                    <td>
                                        ৳ {{
                                            number_format(
                                                $item->unit_price ?? 0,
                                                2
                                            )
                                        }}
                                    </td>

                                    <td>
                                        ৳ {{
                                            number_format(
                                                $item->subtotal ?? 0,
                                                2
                                            )
                                        }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td
                                        colspan="6"
                                        class="sale-invoice-empty"
                                    >
                                        No products found for this invoice.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- Invoice Summary --}}
            <div class="sale-invoice-summary-wrapper">

                <div class="sale-invoice-summary">

                    <div class="sale-invoice-summary-row">

                        <span>
                            Subtotal
                        </span>

                        <strong>
                            ৳ {{
                                number_format(
                                    $sale->subtotal ?? 0,
                                    2
                                )
                            }}
                        </strong>

                    </div>

                    <div class="sale-invoice-summary-row">

                        <span>
                            Discount
                        </span>

                        <strong>
                            ৳ {{
                                number_format(
                                    $sale->discount ?? 0,
                                    2
                                )
                            }}
                        </strong>

                    </div>

                    <div class="sale-invoice-summary-row sale-invoice-grand-total">

                        <span>
                            Grand Total
                        </span>

                        <strong>
                            ৳ {{
                                number_format(
                                    $sale->grand_total ?? 0,
                                    2
                                )
                            }}
                        </strong>

                    </div>

                    <div class="sale-invoice-summary-row">

                        <span>
                            Payment Status
                        </span>

                        <span
                            class="sale-invoice-status {{ $paymentStatusClass }}"
                        >
                            {{ ucfirst($paymentStatus) }}
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </article>

</div>

</x-app-layout>