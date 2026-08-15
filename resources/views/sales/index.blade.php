<x-app-layout>

    @php
        /*
        |--------------------------------------------------------------------------
        | Safe Fallback Values
        |--------------------------------------------------------------------------
        */

        $totalInvoices = $totalInvoices ?? $sales->total();

        $filteredRevenue = $filteredRevenue
            ?? $sales->getCollection()->sum(
                fn($sale) => $sale->grand_total
                ?? $sale->total_amount
                ?? 0
            );

        $paidInvoices = $paidInvoices
            ?? $sales->getCollection()
                ->where('payment_status', 'Paid')
                ->count();

        $pendingInvoices = $pendingInvoices
            ?? $sales->getCollection()
                ->where('payment_status', 'Pending')
                ->count();

        $allFilterUrl = route(
            'sales.index',
            request()->except(['status', 'page'])
        );

        $paidFilterUrl = route(
            'sales.index',
            array_merge(
                request()->except(['status', 'page']),
                ['status' => 'Paid']
            )
        );

        $pendingFilterUrl = route(
            'sales.index',
            array_merge(
                request()->except(['status', 'page']),
                ['status' => 'Pending']
            )
        );

        $hasFilters = request()->filled('search')
            || request()->filled('status')
            || request()->filled('from_date')
            || request()->filled('to_date')
            || request('sort', 'latest') !== 'latest'
            || request('per_page', 10) != 10;
    @endphp

    

    <div class="sales-pro-page" x-data="{
        filtersOpen: {{ $hasFilters ? 'true' : 'false' }},
        deleteOpen: false,
        deleteUrl: '',
        deleteInvoice: ''
    }" @keydown.escape.window="
        deleteOpen = false;
    ">

        {{-- Header --}}
        <section class="sales-pro-header">

            <div class="sales-pro-heading">
                <h1>
                    <span class="sales-pro-heading-icon">
                        <i class="bi bi-bag-check"></i>
                    </span>

                    Sales &amp; Invoices
                </h1>

                <p>
                    Track pharmaceutical sales, invoices and payment collection.
                </p>
            </div>

            <div class="sales-pro-header-actions">

                <button type="button" class="sales-pro-secondary-btn" onclick="window.print()">
                    <i class="bi bi-printer"></i>
                    Print List
                </button>

                <a href="{{ route('sales.create') }}" class="sales-pro-primary-btn">
                    <i class="bi bi-plus-lg"></i>
                    New Sale
                </a>

            </div>

        </section>

        {{-- Messages --}}
        @if(session('success'))
            <div class="sales-pro-flash sales-pro-flash-success">
                <div class="sales-pro-flash-content">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="sales-pro-flash sales-pro-flash-error">
                <div class="sales-pro-flash-content">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        {{-- Summary --}}
        <section class="sales-summary-grid">

            <article class="sales-summary-card sales-summary-blue">
                <div class="sales-summary-top">
                    <span class="sales-summary-label">
                        Total Invoices
                    </span>

                    <span class="sales-summary-icon">
                        <i class="bi bi-receipt"></i>
                    </span>
                </div>

                <div class="sales-summary-value">
                    {{ number_format($totalInvoices) }}
                </div>
            </article>

            <article class="sales-summary-card sales-summary-purple">
                <div class="sales-summary-top">
                    <span class="sales-summary-label">
                        Filtered Revenue
                    </span>

                    <span class="sales-summary-icon">
                        <i class="bi bi-cash-stack"></i>
                    </span>
                </div>

                <div class="sales-summary-value">
                    ৳ {{ number_format($filteredRevenue, 2) }}
                </div>
            </article>

            <article class="sales-summary-card sales-summary-green">
                <div class="sales-summary-top">
                    <span class="sales-summary-label">
                        Paid Invoices
                    </span>

                    <span class="sales-summary-icon">
                        <i class="bi bi-check-circle"></i>
                    </span>
                </div>

                <div class="sales-summary-value">
                    {{ number_format($paidInvoices) }}
                </div>
            </article>

            <article class="sales-summary-card sales-summary-orange">
                <div class="sales-summary-top">
                    <span class="sales-summary-label">
                        Pending Invoices
                    </span>

                    <span class="sales-summary-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </span>
                </div>

                <div class="sales-summary-value">
                    {{ number_format($pendingInvoices) }}
                </div>
            </article>

        </section>

        {{-- Status Tabs --}}
        <nav class="sales-status-navigation">

            <a href="{{ $allFilterUrl }}" class="sales-status-tab {{ !request()->filled('status') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                All

                <span class="sales-status-tab-count">
                    {{ $totalInvoices }}
                </span>
            </a>

            <a href="{{ $paidFilterUrl }}" class="sales-status-tab {{ request('status') === 'Paid' ? 'active' : '' }}">
                <i class="bi bi-check-circle"></i>
                Paid

                <span class="sales-status-tab-count">
                    {{ $paidInvoices }}
                </span>
            </a>

            <a href="{{ $pendingFilterUrl }}"
                class="sales-status-tab {{ request('status') === 'Pending' ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                Pending

                <span class="sales-status-tab-count">
                    {{ $pendingInvoices }}
                </span>
            </a>

        </nav>

      {{-- --filter --}}

      @php
    $salesFilters = [
        [
            'type' => 'search',
            'name' => 'search',
            'label' => 'Search',
            'value' => request('search'),
            'placeholder' =>
                'Invoice, customer, MR or territory...',
            'icon' => 'bi-search',
            'class' => 'app-filter-field--wide',
        ],

        [
            'type' => 'select',
            'name' => 'status',
            'label' => 'Payment',
            'value' => request('status'),
            'options' => [
                '' => 'All Statuses',
                'Paid' => 'Paid',
                'Pending' => 'Pending',
            ],
        ],

        [
            'type' => 'date',
            'name' => 'from_date',
            'label' => 'From',
            'value' => request('from_date'),
            'class' => 'app-filter-field--medium',
        ],

        [
            'type' => 'date',
            'name' => 'to_date',
            'label' => 'To',
            'value' => request('to_date'),
            'class' => 'app-filter-field--medium',
        ],

        [
            'type' => 'select',
            'name' => 'sort',
            'label' => 'Sort',
            'value' => request('sort', 'latest'),
            'options' => [
                'latest' => 'Newest',
                'oldest' => 'Oldest',
                'amount_high' => 'Highest Amount',
                'amount_low' => 'Lowest Amount',
            ],
        ],

        [
            'type' => 'select',
            'name' => 'per_page',
            'label' => 'Rows',
            'value' => request('per_page', 10),
            'class' => 'app-filter-field--compact',
            'options' => [
                10 => '10',
                25 => '25',
                50 => '50',
                100 => '100',
            ],
        ],
    ];
@endphp
<x-filter-bar
    :action="route('sales.index')"
    :reset-url="route('sales.index')"
    :filters="$salesFilters"
    title="Sales Filters"
/>

        {{-- Table --}}
        <section class="sales-table-card">
            <div class="sales-table-wrapper">

                <table class="sales-professional-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Invoice</th>
                            <th>Sale Date</th>
                            <th> Customer</th>
                            <th>Representative</th>
                            <th>Territory</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th style="text-align:right;">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sales as $sale)
                                                @php
                                                    $status = strtolower(
                                                        $sale->payment_status ?? 'pending'
                                                    );

                                                    $statusClass = match ($status) {
                                                        'paid' =>
                                                        'sales-payment-paid',

                                                        'partial',
                                                        'partially paid' =>
                                                        'sales-payment-partial',

                                                        default =>
                                                        'sales-payment-pending',
                                                    };

                                                    $statusIcon = match ($status) {
                                                        'paid' =>
                                                        'bi-check-circle-fill',

                                                        'partial',
                                                        'partially paid' =>
                                                        'bi-circle-half',

                                                        default =>
                                                        'bi-clock-fill',
                                                    };

                                                    $mrName =
                                                        $sale->medicalRepresentative->name
                                                        ?? 'Not Assigned';

                                                    $mrInitial = strtoupper(
                                                        substr($mrName, 0, 1)
                                                    );
                                                @endphp

                                                <tr>
                                                    <td>
                                                        <span class="sales-row-number">
                                                            {{
                                ($sales->firstItem() ?? 1)
                                + $loop->index
                                                            }}
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <a href="{{ route(
                                'sales.show',
                                $sale
                            ) }}" class="sales-invoice-link">
                                                            <i class="bi bi-receipt"></i>
                                                            {{ $sale->invoice_no }}
                                                        </a>
                                                    </td>

                                                    <td>
                                                        <span class="sales-date-primary">
                                                            {{
                                \Carbon\Carbon::parse(
                                    $sale->sale_date
                                )->format('d M Y')
                                                            }}
                                                        </span>

                                                        <span class="sales-date-secondary">
                                                            {{
                                \Carbon\Carbon::parse(
                                    $sale->sale_date
                                )->format('l')
                                                            }}
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <div class="sales-customer-profile">

                                                            <span class="sales-customer-avatar">
                                                                <i class="bi bi-building"></i>
                                                            </span>

                                                            <span>
                                                                <span class="sales-customer-name">
                                                                    {{
                                $sale->customer->customer_name
                                ?? 'Not Assigned'
                                        }}
                                                                </span>

                                                                <span class="sales-customer-code">
                                                                    {{
                                $sale->customer->customer_code
                                ?? 'Legacy Sale'
                                        }}
                                                                </span>
                                                            </span>

                                                        </div>
                                                    </td>

                                                    <td>
                                                        <div class="sales-mr-profile">
                                                            <span class="sales-mr-avatar">
                                                                {{ $mrInitial }}
                                                            </span>

                                                            <span>
                                                                <span class="sales-mr-name">
                                                                    {{ $mrName }}
                                                                </span>

                                                                <span class="sales-mr-role">
                                                                    Medical Representative
                                                                </span>
                                                            </span>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        <span class="sales-territory-badge">
                                                            <i class="bi bi-geo-alt"></i>

                                                            {{
                                $sale->territory->territory_name
                                ?? 'N/A'
                                                            }}
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <span class="sales-amount">
                                                            ৳ {{ number_format(
                                $sale->grand_total
                                ?? $sale->total_amount
                                ?? 0,
                                2
                            ) }}
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <span class="sales-payment-status {{ $statusClass }}">
                                                            <i class="bi {{ $statusIcon }}"></i>
                                                            {{ ucfirst($status) }}
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <div class="sales-row-menu" x-data="{ open: false }" @click.outside="open = false">
                                                            <button type="button" class="sales-row-menu-trigger" @click="open = !open"
                                                                title="More actions">
                                                                <i class="bi bi-three-dots-vertical"></i>
                                                            </button>

                                                            <div x-cloak x-show="open" x-transition class="sales-row-dropdown">
                                                                <a href="{{ route(
                                'sales.show',
                                $sale
                            ) }}" class="sales-row-dropdown-link">
                                                                    <i class="bi bi-eye"></i>
                                                                    View Invoice
                                                                </a>

                                                                <a href="{{ route(
                                'sales.edit',
                                $sale
                            ) }}" class="sales-row-dropdown-link">
                                                                    <i class="bi bi-pencil-square"></i>
                                                                    Edit Sale
                                                                </a>

                                                                <div class="sales-row-dropdown-divider"></div>

                                                                <button type="button" class="sales-row-dropdown-link delete" @click="
                                                                        deleteOpen = true;
                                                                        deleteUrl = @js(
                                                                            route(
                                                                                'sales.destroy',
                                                                                $sale
                                                                            )
                                                                        );
                                                                        deleteInvoice = @js(
                                                                            $sale->invoice_no
                                                                        );
                                                                        open = false;
                                                                    ">
                                                                    <i class="bi bi-trash"></i>
                                                                    Delete Sale
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="sales-empty-state">
                                    <div class="sales-empty-icon">
                                        <i class="bi bi-receipt-cutoff"></i>
                                    </div>

                                    <strong>No sales found</strong>

                                    <span>
                                        Change the filters or create a new sale.
                                    </span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </section>

        {{-- Pagination --}}
        @if($sales->total() > 0)
            <section class="sales-pagination-bar">

                <div class="sales-result-summary">
                    Showing

                    <strong>
                        {{ $sales->firstItem() ?? 0 }}
                    </strong>

                    –

                    <strong>
                        {{ $sales->lastItem() ?? 0 }}
                    </strong>

                    of

                    <strong>
                        {{ $sales->total() }}
                    </strong>

                    invoices
                </div>

                @if($sales->hasPages())
                    <div>
                        {{ $sales->withQueryString()->links() }}
                    </div>
                @endif

            </section>
        @endif

        {{-- Delete Modal --}}
        <div x-cloak x-show="deleteOpen" x-transition.opacity class="sales-modal-overlay"
            @click.self="deleteOpen = false">
            <div class="sales-delete-modal" x-transition.scale>
                <div class="sales-delete-modal-icon">
                    <i class="bi bi-trash3"></i>
                </div>

                <h3>Delete this sale?</h3>

                <p>
                    You are about to delete invoice
                    <strong x-text="deleteInvoice"></strong>.
                    This action cannot be undone.
                </p>

                <div class="sales-delete-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    The sold product quantities will be restored to inventory.
                </div>

                <div class="sales-modal-actions">
                    <button type="button" class="sales-modal-cancel" @click="deleteOpen = false">
                        Cancel
                    </button>

                    <form method="POST" :action="deleteUrl">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="sales-modal-delete">
                            <i class="bi bi-trash"></i>
                            Delete Sale
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

</x-app-layout>