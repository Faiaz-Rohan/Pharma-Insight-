<x-app-layout>

@php
    $user = auth()->user();

    $canViewSales = $user->hasRole(
        'Super Admin',
        'Admin',
        'Sales Manager',
        'MIS Executive',
        'Medical Representative'
    );

    $canViewInventory = $user->hasRole(
        'Super Admin',
        'Admin',
        'Sales Manager',
        'Inventory Manager',
        'MIS Executive'
    );

    $canViewCRM = $user->hasRole(
        'Super Admin',
        'Admin',
        'Sales Manager',
        'MIS Executive'
    );

    $canCreateSale = $user->hasRole(
        'Super Admin',
        'Admin',
        'Sales Manager',
        'Medical Representative'
    );

    $canManageCatalogue = $user->hasRole(
        'Super Admin',
        'Admin',
        'Sales Manager',
        'Inventory Manager'
    );
@endphp

<style>
    .pi-dashboard {
        width: 100%;
        min-width: 0;
        margin: 0;
        padding: 0;
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard Header
    |--------------------------------------------------------------------------
    */

    .pi-dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
        padding: 24px;
        overflow: hidden;
        border: 1px solid #dbe4f0;
        border-radius: 18px;
        background:
            radial-gradient(
                circle at right top,
                rgba(37, 99, 235, 0.12),
                transparent 35%
            ),
            linear-gradient(
                135deg,
                #ffffff 0%,
                #f8fbff 100%
            );
        box-shadow: 0 7px 22px rgba(15, 23, 42, 0.06);
    }

    .pi-dashboard-heading {
        min-width: 0;
    }

    .pi-dashboard-heading h1 {
        margin: 0;
        color: #0f172a;
        font-size: 27px;
        font-weight: 750;
        line-height: 1.2;
    }

    .pi-dashboard-heading p {
        margin: 7px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .pi-dashboard-heading p i {
        margin-right: 5px;
        color: #2563eb;
    }

    .pi-dashboard-role {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        flex-shrink: 0;
        padding: 8px 13px;
        border: 1px solid #bfdbfe;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 700;
    }

    /*
    |--------------------------------------------------------------------------
    | KPI Cards
    |--------------------------------------------------------------------------
    */

    .pi-kpi-grid {
        display: grid;
        grid-template-columns: repeat(
            auto-fit,
            minmax(205px, 1fr)
        );
        gap: 16px;
        width: 100%;
        margin-bottom: 20px;
    }

    .pi-kpi-card {
        position: relative;
        min-width: 0;
        min-height: 135px;
        overflow: hidden;
        padding: 19px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 5px 18px rgba(15, 23, 42, 0.05);
        transition:
            transform 0.22s ease,
            box-shadow 0.22s ease;
    }

    .pi-kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.10);
    }

    .pi-kpi-card::after {
        content: "";
        position: absolute;
        right: -28px;
        bottom: -35px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: var(--kpi-soft);
    }

    .pi-kpi-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
    }

    .pi-kpi-label {
        margin: 0;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
    }

    .pi-kpi-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--kpi-soft);
        color: var(--kpi-color);
        font-size: 18px;
    }

    .pi-kpi-value {
        position: relative;
        z-index: 1;
        margin: 19px 0 0;
        color: #0f172a;
        font-size: 25px;
        font-weight: 750;
        line-height: 1.1;
        word-break: break-word;
    }

    .pi-kpi-note {
        position: relative;
        z-index: 1;
        margin-top: 7px;
        color: #94a3b8;
        font-size: 11px;
    }

    .pi-kpi-green {
        --kpi-color: #16a34a;
        --kpi-soft: #dcfce7;
    }

    .pi-kpi-blue {
        --kpi-color: #2563eb;
        --kpi-soft: #dbeafe;
    }

    .pi-kpi-purple {
        --kpi-color: #9333ea;
        --kpi-soft: #f3e8ff;
    }

    .pi-kpi-orange {
        --kpi-color: #ea580c;
        --kpi-soft: #ffedd5;
    }

    .pi-kpi-red {
        --kpi-color: #dc2626;
        --kpi-soft: #fee2e2;
    }

    .pi-kpi-teal {
        --kpi-color: #0d9488;
        --kpi-soft: #ccfbf1;
    }

    .pi-kpi-cyan {
        --kpi-color: #0891b2;
        --kpi-soft: #cffafe;
    }

    .pi-kpi-indigo {
        --kpi-color: #4f46e5;
        --kpi-soft: #e0e7ff;
    }

    /*
    |--------------------------------------------------------------------------
    | Alert Summary
    |--------------------------------------------------------------------------
    */

    .pi-alert-grid {
        display: grid;
        grid-template-columns: repeat(
            auto-fit,
            minmax(220px, 1fr)
        );
        gap: 13px;
        margin-bottom: 20px;
    }

    .pi-alert-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 13px;
        font-size: 12px;
        font-weight: 650;
    }

    .pi-alert-card i {
        font-size: 18px;
    }

    .pi-alert-warning {
        border: 1px solid #fed7aa;
        background: #fff7ed;
        color: #c2410c;
    }

    .pi-alert-danger {
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .pi-alert-info {
        border: 1px solid #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    /*
    |--------------------------------------------------------------------------
    | Main Dashboard Grid
    |--------------------------------------------------------------------------
    */

    .pi-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr);
        gap: 18px;
        width: 100%;
        margin-bottom: 18px;
    }

    .pi-two-column-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        width: 100%;
        margin-bottom: 18px;
    }

    .pi-panel {
        min-width: 0;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 5px 18px rgba(15, 23, 42, 0.05);
    }

    .pi-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 18px 20px;
        border-bottom: 1px solid #edf2f7;
    }

    .pi-panel-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: #0f172a;
        font-size: 15px;
        font-weight: 750;
    }

    .pi-panel-title i {
        color: #2563eb;
        font-size: 17px;
    }

    .pi-panel-link {
        color: #2563eb;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
    }

    .pi-panel-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .pi-panel-body {
        min-width: 0;
        padding: 19px;
    }

    /*
    |--------------------------------------------------------------------------
    | Chart
    |--------------------------------------------------------------------------
    */

    .pi-chart-container {
        position: relative;
        width: 100%;
        height: 315px;
    }

    /*
    |--------------------------------------------------------------------------
    | Business Snapshot
    |--------------------------------------------------------------------------
    */

    .pi-snapshot-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .pi-snapshot-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 12px 13px;
        border: 1px solid #edf2f7;
        border-radius: 11px;
        background: #f8fafc;
    }

    .pi-snapshot-label {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #475569;
        font-size: 12px;
        font-weight: 650;
    }

    .pi-snapshot-label i {
        color: #2563eb;
    }

    .pi-snapshot-value {
        color: #0f172a;
        font-size: 13px;
        font-weight: 750;
        text-align: right;
    }

    .pi-best-seller {
        margin-top: 16px;
        padding: 15px;
        border-radius: 13px;
        background:
            linear-gradient(
                135deg,
                #eff6ff,
                #eef2ff
            );
    }

    .pi-best-seller small {
        display: block;
        color: #64748b;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .pi-best-seller strong {
        display: block;
        margin-top: 7px;
        color: #1e3a8a;
        font-size: 15px;
    }

    .pi-best-seller span {
        display: block;
        margin-top: 5px;
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
    }

    /*
    |--------------------------------------------------------------------------
    | Quick Actions
    |--------------------------------------------------------------------------
    */

    .pi-quick-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-top: 16px;
    }

    .pi-quick-action {
        display: flex;
        align-items: center;
        gap: 8px;
        min-height: 43px;
        padding: 10px;
        border: 1px solid #dbe4f0;
        border-radius: 10px;
        background: #ffffff;
        color: #334155;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        transition: 0.2s;
    }

    .pi-quick-action:hover {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #2563eb;
        transform: translateY(-1px);
    }

    /*
    |--------------------------------------------------------------------------
    | Tables
    |--------------------------------------------------------------------------
    */

    .pi-table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .pi-table {
        width: 100%;
        min-width: 520px;
        border-collapse: collapse;
    }

    .pi-table th {
        padding: 11px 12px;
        background: #f8fafc;
        color: #64748b;
        text-align: left;
        white-space: nowrap;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .pi-table td {
        padding: 12px;
        border-bottom: 1px solid #edf2f7;
        color: #334155;
        font-size: 12px;
        vertical-align: middle;
    }

    .pi-table tbody tr:last-child td {
        border-bottom: none;
    }

    .pi-table tbody tr:hover {
        background: #f8fafc;
    }

    .pi-table-primary {
        color: #0f172a;
        font-weight: 700;
    }

    .pi-stock-badge {
        display: inline-flex;
        min-width: 45px;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 999px;
        background: #fee2e2;
        color: #b91c1c;
        font-size: 11px;
        font-weight: 750;
    }

    .pi-empty-state {
        padding: 30px !important;
        color: #94a3b8 !important;
        text-align: center !important;
    }

    /*
    |--------------------------------------------------------------------------
    | Responsive
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1150px) {
        .pi-main-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 900px) {
        .pi-two-column-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 700px) {
        .pi-dashboard-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 19px;
        }

        .pi-dashboard-heading h1 {
            font-size: 23px;
        }

        .pi-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 480px) {
        .pi-kpi-grid {
            grid-template-columns: 1fr;
        }

        .pi-quick-actions {
            grid-template-columns: 1fr;
        }

        .pi-panel-header,
        .pi-panel-body {
            padding-left: 15px;
            padding-right: 15px;
        }
    }
</style>

<div class="pi-dashboard">

    {{-- Header --}}
    <section class="pi-dashboard-header">
        <div class="pi-dashboard-heading">
            <h1>Business Overview</h1>

            <p>
                <i class="bi bi-calendar3"></i>
                {{ now()->format('l, d F Y') }}
            </p>
        </div>

        <div class="pi-dashboard-role">
            <i class="bi bi-shield-check"></i>
            {{ $user->role?->name ?? 'No Role' }}
        </div>
    </section>

    {{-- KPI Cards --}}
    <section class="pi-kpi-grid">

        @if($canViewSales)
            <article class="pi-kpi-card pi-kpi-green">
                <div class="pi-kpi-top">
                    <p class="pi-kpi-label">Total Revenue</p>

                    <div class="pi-kpi-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>

                <h2 class="pi-kpi-value">
                    ৳ {{ number_format($totalRevenue ?? 0, 2) }}
                </h2>

                <div class="pi-kpi-note">
                    Lifetime sales revenue
                </div>
            </article>

            <article class="pi-kpi-card pi-kpi-blue">
                <div class="pi-kpi-top">
                    <p class="pi-kpi-label">Monthly Revenue</p>

                    <div class="pi-kpi-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>

                <h2 class="pi-kpi-value">
                    ৳ {{ number_format($monthlyRevenue ?? 0, 2) }}
                </h2>

                <div class="pi-kpi-note">
                    {{ now()->format('F Y') }}
                </div>
            </article>

            <article class="pi-kpi-card pi-kpi-purple">
                <div class="pi-kpi-top">
                    <p class="pi-kpi-label">Total Orders</p>

                    <div class="pi-kpi-icon">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>

                <h2 class="pi-kpi-value">
                    {{ number_format($totalSales ?? 0) }}
                </h2>

                <div class="pi-kpi-note">
                    {{ $todaySales ?? 0 }} orders today
                </div>
            </article>

            <article class="pi-kpi-card pi-kpi-indigo">
                <div class="pi-kpi-top">
                    <p class="pi-kpi-label">Average Order Value</p>

                    <div class="pi-kpi-icon">
                        <i class="bi bi-calculator"></i>
                    </div>
                </div>

                <h2 class="pi-kpi-value">
                    ৳ {{ number_format($averageOrderValue ?? 0, 2) }}
                </h2>

                <div class="pi-kpi-note">
                    Average invoice amount
                </div>
            </article>
        @endif

        @if($canViewInventory)
            <article class="pi-kpi-card pi-kpi-teal">
                <div class="pi-kpi-top">
                    <p class="pi-kpi-label">Products</p>

                    <div class="pi-kpi-icon">
                        <i class="bi bi-capsule"></i>
                    </div>
                </div>

                <h2 class="pi-kpi-value">
                    {{ number_format($products ?? 0) }}
                </h2>

                <div class="pi-kpi-note">
                    Active catalogue items
                </div>
            </article>

            <article class="pi-kpi-card pi-kpi-cyan">
                <div class="pi-kpi-top">
                    <p class="pi-kpi-label">Stock Units</p>

                    <div class="pi-kpi-icon">
                        <i class="bi bi-boxes"></i>
                    </div>
                </div>

                <h2 class="pi-kpi-value">
                    {{ number_format($inventoryUnits ?? 0) }}
                </h2>

                <div class="pi-kpi-note">
                    Across {{ $inventory ?? 0 }} stock records
                </div>
            </article>

            <article class="pi-kpi-card pi-kpi-orange">
                <div class="pi-kpi-top">
                    <p class="pi-kpi-label">Low Stock</p>

                    <div class="pi-kpi-icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>

                <h2 class="pi-kpi-value">
                    {{ number_format($lowStock ?? 0) }}
                </h2>

                <div class="pi-kpi-note">
                    Products requiring attention
                </div>
            </article>
        @endif

        @if($canViewCRM)
            <article class="pi-kpi-card pi-kpi-blue">
                <div class="pi-kpi-top">
                    <p class="pi-kpi-label">Customers</p>

                    <div class="pi-kpi-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>

                <h2 class="pi-kpi-value">
                    {{ number_format($totalCustomers ?? 0) }}
                </h2>

                <div class="pi-kpi-note">
                    Registered customer accounts
                </div>
            </article>
        @endif

    </section>

    {{-- Alerts --}}
    <section class="pi-alert-grid">

        @if($canViewInventory)
            <div class="pi-alert-card pi-alert-warning">
                <i class="bi bi-clock-history"></i>

                <span>
                    {{ $nearExpiry ?? 0 }}
                    product records will expire within 30 days.
                </span>
            </div>

            <div class="pi-alert-card pi-alert-danger">
                <i class="bi bi-x-octagon"></i>

                <span>
                    {{ $expired ?? 0 }}
                    expired product records require action.
                </span>
            </div>
        @endif

        @if($canViewSales)
            <div class="pi-alert-card pi-alert-info">
                <i class="bi bi-credit-card"></i>

                <span>
                    {{ $pendingPayments ?? 0 }}
                    sales invoices have pending payments.
                </span>
            </div>
        @endif

    </section>

    {{-- Chart and Snapshot --}}
    <section class="pi-main-grid">

        @if($canViewSales)
            <article class="pi-panel">
                <div class="pi-panel-header">
                    <h3 class="pi-panel-title">
                        <i class="bi bi-graph-up"></i>
                        Six-Month Sales Trend
                    </h3>

                    @if($user->hasRole(
                        'Super Admin',
                        'Admin',
                        'MIS Executive'
                    ))
                        <a
                            href="{{ route('reports.sales') }}"
                            class="pi-panel-link"
                        >
                            View report
                        </a>
                    @endif
                </div>

                <div class="pi-panel-body">
                    <div class="pi-chart-container">
                        <canvas id="monthlySalesChart"></canvas>
                    </div>
                </div>
            </article>
        @endif

        <article class="pi-panel">
            <div class="pi-panel-header">
                <h3 class="pi-panel-title">
                    <i class="bi bi-speedometer2"></i>
                    Business Snapshot
                </h3>
            </div>

            <div class="pi-panel-body">
                <div class="pi-snapshot-list">

                    @if($canViewSales)
                        <div class="pi-snapshot-item">
                            <span class="pi-snapshot-label">
                                <i class="bi bi-calendar-check"></i>
                                Today's Orders
                            </span>

                            <span class="pi-snapshot-value">
                                {{ $todaySales ?? 0 }}
                            </span>
                        </div>

                        <div class="pi-snapshot-item">
                            <span class="pi-snapshot-label">
                                <i class="bi bi-hourglass-split"></i>
                                Pending Payments
                            </span>

                            <span class="pi-snapshot-value">
                                {{ $pendingPayments ?? 0 }}
                            </span>
                        </div>
                    @endif

                    @if($canViewInventory)
                        <div class="pi-snapshot-item">
                            <span class="pi-snapshot-label">
                                <i class="bi bi-box-seam"></i>
                                Inventory Records
                            </span>

                            <span class="pi-snapshot-value">
                                {{ $inventory ?? 0 }}
                            </span>
                        </div>

                        <div class="pi-snapshot-item">
                            <span class="pi-snapshot-label">
                                <i class="bi bi-exclamation-circle"></i>
                                Expired Records
                            </span>

                            <span class="pi-snapshot-value">
                                {{ $expired ?? 0 }}
                            </span>
                        </div>
                    @endif

                    @if($canViewCRM)
                        <div class="pi-snapshot-item">
                            <span class="pi-snapshot-label">
                                <i class="bi bi-person-badge"></i>
                                Medical Representatives
                            </span>

                            <span class="pi-snapshot-value">
                                {{ $mrs ?? 0 }}
                            </span>
                        </div>

                        <div class="pi-snapshot-item">
                            <span class="pi-snapshot-label">
                                <i class="bi bi-geo-alt"></i>
                                Territories
                            </span>

                            <span class="pi-snapshot-value">
                                {{ $territories ?? 0 }}
                            </span>
                        </div>
                    @endif

                </div>

                @if($canViewSales && $bestMR)
                    <div class="pi-best-seller">
                        <small>Top Medical Representative</small>

                        <strong>
                            {{ $bestMR->mr_name ?? 'N/A' }}
                        </strong>

                        <span>
                            ৳ {{ number_format(
                                $bestMR->total_sales ?? 0,
                                2
                            ) }}
                        </span>
                    </div>
                @endif

                <div class="pi-quick-actions">

                    @if($canCreateSale)
                        <a
                            href="{{ route('sales.create') }}"
                            class="pi-quick-action"
                        >
                            <i class="bi bi-cart-plus"></i>
                            New Sale
                        </a>
                    @endif

                    @if($canManageCatalogue)
                        <a
                            href="{{ route('products.create') }}"
                            class="pi-quick-action"
                        >
                            <i class="bi bi-capsule"></i>
                            Add Product
                        </a>

                        <a
                            href="{{ route('inventory.create') }}"
                            class="pi-quick-action"
                        >
                            <i class="bi bi-box-arrow-in-down"></i>
                            Stock Entry
                        </a>
                    @endif

                    @if($canViewCRM)
                        <a
                            href="{{ route('customers.create') }}"
                            class="pi-quick-action"
                        >
                            <i class="bi bi-person-plus"></i>
                            Add Customer
                        </a>
                    @endif

                </div>
            </div>
        </article>

    </section>

    {{-- Recent Sales and Top Products --}}
    <section class="pi-two-column-grid">

        @if($canViewSales)
            <article class="pi-panel">
                <div class="pi-panel-header">
                    <h3 class="pi-panel-title">
                        <i class="bi bi-clock-history"></i>
                        Recent Sales
                    </h3>

                    <a
                        href="{{ route('sales.index') }}"
                        class="pi-panel-link"
                    >
                        View all
                    </a>
                </div>

                <div class="pi-table-wrapper">
                    <table class="pi-table">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Date</th>
                                <th>Representative</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentSales ?? [] as $sale)
                                <tr>
                                    <td class="pi-table-primary">
                                        {{ $sale->invoice_no }}
                                    </td>

                                    <td>{{ $sale->sale_date }}</td>

                                    <td>
                                        {{
                                            $sale->medicalRepresentative->name
                                            ?? 'N/A'
                                        }}
                                    </td>

                                    <td>
                                        ৳ {{ number_format(
                                            $sale->grand_total
                                            ?? $sale->total_amount
                                            ?? 0,
                                            2
                                        ) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="4"
                                        class="pi-empty-state"
                                    >
                                        No recent sales found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        @endif

        @if($canViewInventory)
            <article class="pi-panel">
                <div class="pi-panel-header">
                    <h3 class="pi-panel-title">
                        <i class="bi bi-trophy"></i>
                        Top Products
                    </h3>

                    <a
                        href="{{ route('products.index') }}"
                        class="pi-panel-link"
                    >
                        View products
                    </a>
                </div>

                <div class="pi-table-wrapper">
                    <table class="pi-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Units Sold</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($topProducts ?? [] as $product)
                                <tr>
                                    <td class="pi-table-primary">
                                        {{ $product->product_name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ number_format($product->sold ?? 0) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="2"
                                        class="pi-empty-state"
                                    >
                                        No product sales data found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        @endif

    </section>

    {{-- Top Sellers and Stock Alerts --}}
    <section class="pi-two-column-grid">

        @if($canViewSales)
            <article class="pi-panel">
                <div class="pi-panel-header">
                    <h3 class="pi-panel-title">
                        <i class="bi bi-award"></i>
                        Top Sellers
                    </h3>
                </div>

                <div class="pi-table-wrapper">
                    <table class="pi-table">
                        <thead>
                            <tr>
                                <th>Medical Representative</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($topSellers ?? [] as $seller)
                                <tr>
                                    <td class="pi-table-primary">
                                        {{ $seller->mr_name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        ৳ {{ number_format(
                                            $seller->total_sales ?? 0,
                                            2
                                        ) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="2"
                                        class="pi-empty-state"
                                    >
                                        No seller data found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        @endif

        @if($canViewInventory)
            <article class="pi-panel">
                <div class="pi-panel-header">
                    <h3 class="pi-panel-title">
                        <i class="bi bi-exclamation-triangle"></i>
                        Low Stock Alerts
                    </h3>

                    <a
                        href="{{ route('inventory.index') }}"
                        class="pi-panel-link"
                    >
                        Manage stock
                    </a>
                </div>

                <div class="pi-table-wrapper">
                    <table class="pi-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Current Stock</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($lowStockProducts ?? [] as $item)
                                <tr>
                                    <td class="pi-table-primary">
                                        {{
                                            optional($item->product)
                                                ->product_name
                                            ?? 'N/A'
                                        }}
                                    </td>

                                    <td>
                                        <span class="pi-stock-badge">
                                            {{ $item->current_stock ?? 0 }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="2"
                                        class="pi-empty-state"
                                    >
                                        No low-stock alerts.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        @endif

    </section>

</div>

@if($canViewSales)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById(
                'monthlySalesChart'
            );

            if (!canvas || typeof window.Chart === 'undefined') {
                return;
            }

            const labels = {{
                \Illuminate\Support\Js::from(
                    $monthlySalesLabels ?? []
                )
            }};

            const values = {{
                \Illuminate\Support\Js::from(
                    $monthlySalesData ?? []
                )
            }};

            new window.Chart(canvas, {
                type: 'line',

                data: {
                    labels: labels,

                    datasets: [{
                        label: 'Revenue',
                        data: values,
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.10)',
                        borderWidth: 3,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#2563eb',
                        pointBorderWidth: 2,
                        tension: 0.35,
                        fill: true
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        mode: 'index',
                        intersect: false
                    },

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return '৳ ' +
                                        Number(
                                            context.parsed.y || 0
                                        ).toLocaleString();
                                }
                            }
                        }
                    },

                    scales: {
                        x: {
                            grid: {
                                display: false
                            },

                            ticks: {
                                color: '#64748b',
                                font: {
                                    size: 11
                                }
                            }
                        },

                        y: {
                            beginAtZero: true,

                            grid: {
                                color: '#eef2f7'
                            },

                            ticks: {
                                color: '#64748b',

                                callback: function (value) {
                                    return '৳ ' +
                                        Number(value).toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endif

</x-app-layout>