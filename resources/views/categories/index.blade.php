<x-app-layout>

@php
    $totalCategories = $totalCategories ?? $categories->total();
    $activeCategories = $activeCategories ?? 0;
    $inactiveCategories = $inactiveCategories ?? 0;
    $assignedProducts = $assignedProducts ?? 0;

    $hasFilters =
        request()->filled('search')
        || request()->filled('status')
        || request('sort', 'latest') !== 'latest'
        || request('per_page', 10) != 10;

    $allCategoriesUrl = route(
        'categories.index',
        request()->except(['status', 'page'])
    );

    $activeCategoriesUrl = route(
        'categories.index',
        array_merge(
            request()->except(['status', 'page']),
            ['status' => 1]
        )
    );

    $inactiveCategoriesUrl = route(
        'categories.index',
        array_merge(
            request()->except(['status', 'page']),
            ['status' => 0]
        )
    );
@endphp

<style>
    [x-cloak] {
        display: none !important;
    }

    .category-pro-page {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        margin: 0;
        padding: 0;
    }

    /*
    |--------------------------------------------------------------------------
    | Header
    |--------------------------------------------------------------------------
    */

    .category-pro-header {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
        margin-bottom: 18px;
        padding: 25px;
        overflow: hidden;
        border: 1px solid #dbe4f0;
        border-radius: 18px;
        background:
            radial-gradient(
                circle at 92% 5%,
                rgba(13, 148, 136, 0.15),
                transparent 34%
            ),
            linear-gradient(
                135deg,
                #ffffff 0%,
                #f7fffd 100%
            );
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }

    .category-pro-header::after {
        content: "";
        position: absolute;
        right: -48px;
        bottom: -70px;
        width: 170px;
        height: 170px;
        border-radius: 50%;
        background: rgba(20, 184, 166, 0.06);
        pointer-events: none;
    }

    .category-pro-heading {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .category-pro-heading h1 {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
        color: #0f172a;
        font-size: 27px;
        font-weight: 750;
        line-height: 1.2;
    }

    .category-pro-heading-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #ccfbf1;
        color: #0f766e;
        font-size: 21px;
    }

    .category-pro-heading p {
        margin: 8px 0 0 56px;
        color: #64748b;
        font-size: 12px;
    }

    .category-pro-header-actions {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .category-primary-button {
        min-height: 43px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 17px;
        border-radius: 10px;
        background: linear-gradient(
            135deg,
            #0d9488,
            #14b8a6
        );
        color: #ffffff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 750;
        box-shadow: 0 7px 18px rgba(13, 148, 136, 0.23);
        transition: 0.2s ease;
    }

    .category-primary-button:hover {
        background: linear-gradient(
            135deg,
            #0f766e,
            #0d9488
        );
        color: #ffffff;
        transform: translateY(-1px);
    }

    /*
    |--------------------------------------------------------------------------
    | Flash Messages
    |--------------------------------------------------------------------------
    */

    .category-flash {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 18px;
        padding: 14px 16px;
        border-radius: 13px;
        font-size: 12px;
        font-weight: 650;
    }

    .category-flash-success {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #15803d;
    }

    .category-flash-error {
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    /*
    |--------------------------------------------------------------------------
    | Summary Cards
    |--------------------------------------------------------------------------
    */

    .category-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .category-summary-card {
        position: relative;
        min-width: 0;
        min-height: 112px;
        overflow: hidden;
        padding: 17px;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        background: #ffffff;
        box-shadow: 0 5px 17px rgba(15, 23, 42, 0.05);
        transition: 0.2s ease;
    }

    .category-summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 11px 25px rgba(15, 23, 42, 0.09);
    }

    .category-summary-card::after {
        content: "";
        position: absolute;
        right: -25px;
        bottom: -32px;
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: var(--category-soft);
    }

    .category-summary-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .category-summary-label {
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
    }

    .category-summary-icon {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: var(--category-soft);
        color: var(--category-color);
        font-size: 17px;
    }

    .category-summary-value {
        position: relative;
        z-index: 1;
        margin-top: 14px;
        color: #0f172a;
        font-size: 21px;
        font-weight: 750;
        line-height: 1.15;
    }

    .category-summary-teal {
        --category-color: #0d9488;
        --category-soft: #ccfbf1;
    }

    .category-summary-green {
        --category-color: #16a34a;
        --category-soft: #dcfce7;
    }

    .category-summary-red {
        --category-color: #dc2626;
        --category-soft: #fee2e2;
    }

    .category-summary-purple {
        --category-color: #9333ea;
        --category-soft: #f3e8ff;
    }

    /*
    |--------------------------------------------------------------------------
    | Status Tabs
    |--------------------------------------------------------------------------
    */

    .category-status-tabs {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        overflow-x: auto;
        scrollbar-width: none;
    }

    .category-status-tabs::-webkit-scrollbar {
        display: none;
    }

    .category-status-tab {
        min-height: 37px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        flex-shrink: 0;
        padding: 0 13px;
        border: 1px solid #dbe4f0;
        border-radius: 999px;
        background: #ffffff;
        color: #64748b;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        transition: 0.2s ease;
    }

    .category-status-tab:hover {
        border-color: #99f6e4;
        background: #f0fdfa;
        color: #0f766e;
    }

    .category-status-tab.active {
        border-color: #0d9488;
        background: #0d9488;
        color: #ffffff;
        box-shadow: 0 5px 14px rgba(13, 148, 136, 0.20);
    }

    .category-status-count {
        min-width: 21px;
        height: 21px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 6px;
        border-radius: 999px;
        background: rgba(148, 163, 184, 0.15);
        font-size: 10px;
    }

    .category-status-tab.active .category-status-count {
        background: rgba(255, 255, 255, 0.20);
    }

    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

   .app-filter-apply {
    padding: 0 12px;
    border: none;
    background: #0d9488;
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.16);
}

.app-filter-apply:hover {
    background: #0d9488;
    transform: translateY(-1px);
}

.app-filter-reset {
    width: 36px;
    flex-shrink: 0;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #64748b;
}

.app-filter-reset:hover {
    border-color: #bfdbfe;
    background: #eff6ff;
    color: #0d9488;
}
    /*
    |--------------------------------------------------------------------------
    | Table
    |--------------------------------------------------------------------------
    */

    .category-table-card {
        width: 100%;
        max-width: 100%;
        overflow: visible;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
    }

    .category-table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        border-radius: 16px;
    }

    .category-table {
        width: 100%;
        min-width: 980px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .category-table thead th {
        padding: 13px 14px;
        border-bottom: 1px solid #dbe4f0;
        background: #f8fafc;
        color: #64748b;
        text-align: left;
        white-space: nowrap;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .category-table tbody td {
        padding: 14px;
        border-bottom: 1px solid #edf2f7;
        color: #475569;
        text-align: left;
        vertical-align: middle;
        font-size: 11px;
    }

    .category-table tbody tr:last-child td {
        border-bottom: none;
    }

    .category-table tbody tr {
        transition: 0.18s ease;
    }

    .category-table tbody tr:hover {
        background: #f7fffd;
        box-shadow: inset 3px 0 0 #14b8a6;
    }

    .category-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 220px;
    }

    .category-avatar {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #ccfbf1;
        color: #0f766e;
        font-size: 17px;
    }

    .category-name {
        display: block;
        max-width: 210px;
        overflow: hidden;
        color: #0f172a;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .category-id {
        display: block;
        margin-top: 3px;
        color: #94a3b8;
        font-size: 9px;
    }

    .category-description {
        display: block;
        max-width: 310px;
        overflow: hidden;
        color: #64748b;
        line-height: 1.5;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .category-product-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 60px;
        justify-content: center;
        padding: 6px 9px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #475569;
        font-size: 10px;
        font-weight: 700;
    }

    .category-date-primary {
        display: block;
        color: #334155;
        font-weight: 700;
        white-space: nowrap;
    }

    .category-date-secondary {
        display: block;
        margin-top: 3px;
        color: #94a3b8;
        font-size: 9px;
        white-space: nowrap;
    }

    .category-status {
        min-width: 76px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 750;
    }

    .category-status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .category-status-inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    /*
    |--------------------------------------------------------------------------
    | Actions
    |--------------------------------------------------------------------------
    */

    .category-row-menu {
        position: relative;
        display: flex;
        justify-content: flex-end;
    }

    .category-row-trigger {
        width: 34px;
        height: 34px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #ffffff;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.2s;
    }

    .category-row-trigger:hover {
        border-color: #99f6e4;
        background: #f0fdfa;
        color: #0f766e;
    }

    .category-row-dropdown {
        position: absolute;
        top: calc(100% + 7px);
        right: 0;
        z-index: 100;
        width: 180px;
        padding: 6px;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        background: #ffffff;
        box-shadow: 0 16px 38px rgba(15, 23, 42, 0.16);
    }

    .category-row-link {
        width: 100%;
        min-height: 36px;
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 0 10px;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #475569;
        text-decoration: none;
        text-align: left;
        cursor: pointer;
        font-size: 11px;
        font-weight: 650;
    }

    .category-row-link:hover {
        background: #f0fdfa;
        color: #0f766e;
    }

    .category-row-link.delete {
        color: #dc2626;
    }

    .category-row-link.delete:hover {
        background: #fef2f2;
        color: #b91c1c;
    }

    .category-row-divider {
        margin: 5px 0;
        border-top: 1px solid #edf2f7;
    }

    /*
    |--------------------------------------------------------------------------
    | Empty and Pagination
    |--------------------------------------------------------------------------
    */

    .category-empty {
        padding: 55px 25px !important;
        text-align: center !important;
    }

    .category-empty-icon {
        width: 55px;
        height: 55px;
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #ccfbf1;
        color: #0f766e;
        font-size: 24px;
    }

    .category-empty strong {
        display: block;
        color: #334155;
        font-size: 14px;
    }

    .category-empty span {
        display: block;
        margin-top: 5px;
        color: #94a3b8;
        font-size: 11px;
    }

    .category-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-top: 16px;
        padding: 0 3px;
        flex-wrap: wrap;
    }

    .category-result-summary {
        color: #64748b;
        font-size: 10px;
    }

    .category-result-summary strong {
        color: #334155;
        font-weight: 750;
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Modal
    |--------------------------------------------------------------------------
    */

    .category-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 5000;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(15, 23, 42, 0.56);
        backdrop-filter: blur(4px);
    }

    .category-delete-modal {
        width: 100%;
        max-width: 430px;
        padding: 24px;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 26px 65px rgba(15, 23, 42, 0.28);
    }

    .category-delete-icon {
        width: 48px;
        height: 48px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #fee2e2;
        color: #dc2626;
        font-size: 21px;
    }

    .category-delete-modal h3 {
        margin: 0;
        color: #0f172a;
        font-size: 18px;
        font-weight: 750;
    }

    .category-delete-modal p {
        margin: 9px 0 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    .category-delete-warning {
        margin-top: 14px;
        padding: 11px 12px;
        border: 1px solid #fed7aa;
        border-radius: 10px;
        background: #fff7ed;
        color: #c2410c;
        font-size: 10px;
        font-weight: 650;
    }

    .category-modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        margin-top: 21px;
    }

    .category-modal-cancel,
    .category-modal-delete {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 15px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
    }

    .category-modal-cancel {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
    }

    .category-modal-delete {
        border: none;
        background: #dc2626;
        color: #ffffff;
    }

    /*
    |--------------------------------------------------------------------------
    | Responsive
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1100px) {
        .category-filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .category-filter-actions {
            width: 100%;
        }
    }

    @media (max-width: 1050px) {
        .category-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 750px) {
        .category-pro-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 19px;
        }

        .category-pro-heading h1 {
            font-size: 22px;
        }

        .category-pro-heading p {
            margin-left: 0;
        }

        .category-pro-header-actions,
        .category-primary-button {
            width: 100%;
        }

        .category-filter-form {
            grid-template-columns: 1fr;
        }

        .category-filter-actions {
            width: 100%;
        }

        .category-filter-apply,
        .category-filter-reset {
            flex: 1;
        }
    }

    @media (max-width: 520px) {
        .category-summary-grid {
            grid-template-columns: 1fr;
        }

        .category-pagination {
            align-items: stretch;
            flex-direction: column;
        }

        .category-modal-actions {
            flex-direction: column-reverse;
        }

        .category-modal-cancel,
        .category-modal-delete {
            width: 100%;
        }
    }
</style>

<div
    class="category-pro-page"
    x-data="{
        deleteOpen: false,
        deleteUrl: '',
        deleteName: '',
        deleteCount: 0
    }"
    @keydown.escape.window="deleteOpen = false"
>

    {{-- Header --}}
    <section class="category-pro-header">

        <div class="category-pro-heading">
            <h1>
                <span class="category-pro-heading-icon">
                    <i class="bi bi-folder2-open"></i>
                </span>

                Categories Catalogue
            </h1>

            <p>
                Organize pharmaceutical products into manageable categories.
            </p>
        </div>

        <div class="category-pro-header-actions">
            <a
                href="{{ route('categories.create') }}"
                class="category-primary-button"
            >
                <i class="bi bi-plus-lg"></i>
                Add New Category
            </a>
        </div>

    </section>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="category-flash category-flash-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="category-flash category-flash-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Summary Cards --}}
    <section class="category-summary-grid">

        <article class="category-summary-card category-summary-teal">
            <div class="category-summary-top">
                <span class="category-summary-label">
                    Total Categories
                </span>

                <span class="category-summary-icon">
                    <i class="bi bi-collection"></i>
                </span>
            </div>

            <div class="category-summary-value">
                {{ number_format($totalCategories) }}
            </div>
        </article>

        <article class="category-summary-card category-summary-green">
            <div class="category-summary-top">
                <span class="category-summary-label">
                    Active Categories
                </span>

                <span class="category-summary-icon">
                    <i class="bi bi-check-circle"></i>
                </span>
            </div>

            <div class="category-summary-value">
                {{ number_format($activeCategories) }}
            </div>
        </article>

        <article class="category-summary-card category-summary-red">
            <div class="category-summary-top">
                <span class="category-summary-label">
                    Inactive Categories
                </span>

                <span class="category-summary-icon">
                    <i class="bi bi-x-circle"></i>
                </span>
            </div>

            <div class="category-summary-value">
                {{ number_format($inactiveCategories) }}
            </div>
        </article>

        <article class="category-summary-card category-summary-purple">
            <div class="category-summary-top">
                <span class="category-summary-label">
                    Assigned Products
                </span>

                <span class="category-summary-icon">
                    <i class="bi bi-capsule-pill"></i>
                </span>
            </div>

            <div class="category-summary-value">
                {{ number_format($assignedProducts) }}
            </div>
        </article>

    </section>

    {{-- Status Tabs --}}
    <nav class="category-status-tabs">

        <a
            href="{{ $allCategoriesUrl }}"
            class="category-status-tab {{ !request()->filled('status') ? 'active' : '' }}"
        >
            <i class="bi bi-grid"></i>
            All

            <span class="category-status-count">
                {{ $totalCategories }}
            </span>
        </a>

        <a
            href="{{ $activeCategoriesUrl }}"
            class="category-status-tab {{ request('status') === '1' ? 'active' : '' }}"
        >
            <i class="bi bi-check-circle"></i>
            Active

            <span class="category-status-count">
                {{ $activeCategories }}
            </span>
        </a>

        <a
            href="{{ $inactiveCategoriesUrl }}"
            class="category-status-tab {{ request('status') === '0' ? 'active' : '' }}"
        >
            <i class="bi bi-x-circle"></i>
            Inactive

            <span class="category-status-count">
                {{ $inactiveCategories }}
            </span>
        </a>

    </nav>

   @php
    $categoryFilters = [
        [
            'type' => 'search',
            'name' => 'search',
            'label' => 'Search',
            'value' => request('search'),
            'placeholder' =>
                'Category name or description...',
            'icon' => 'bi-search',
            'class' => 'app-filter-field--wide',
        ],

        [
            'type' => 'select',
            'name' => 'status',
            'label' => 'Status',
            'value' => request('status'),
            'options' => [
                '' => 'All Statuses',
                1 => 'Active',
                0 => 'Inactive',
            ],
        ],

        [
            'type' => 'select',
            'name' => 'sort',
            'label' => 'Sort',
            'value' => request('sort', 'latest'),
            'options' => [
                'latest' => 'Newest',
                'oldest' => 'Oldest',
                'name_asc' => 'Name A-Z',
                'name_desc' => 'Name Z-A',
                'products_high' => 'Most Products',
                'products_low' => 'Fewest Products',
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
    :action="route('categories.index')"
    :reset-url="route('categories.index')"
    :filters="$categoryFilters"
    title="Category Filters"
/>
    {{-- Table --}}
    <section class="category-table-card">
        <div class="category-table-wrapper">

            <table class="category-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Products</th>
                        <th>Created Date</th>
                        <th>Status</th>
                        <th style="text-align:right;">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                {{
                                    ($categories->firstItem() ?? 1)
                                    + $loop->index
                                }}
                            </td>

                            <td>
                                <div class="category-profile">
                                    <span class="category-avatar">
                                        <i class="bi bi-folder"></i>
                                    </span>

                                    <span>
                                        <span class="category-name">
                                            {{ $category->name }}
                                        </span>

                                        <span class="category-id">
                                            Category ID:
                                            {{ $category->id }}
                                        </span>
                                    </span>
                                </div>
                            </td>

                            <td>
                                <span
                                    class="category-description"
                                    title="{{ $category->description }}"
                                >
                                    {{
                                        $category->description
                                        ?: 'Description not added'
                                    }}
                                </span>
                            </td>

                            <td>
                                <span class="category-product-count">
                                    <i class="bi bi-capsule"></i>

                                    {{
                                        $category->products_count
                                        ?? 0
                                    }}
                                </span>
                            </td>

                            <td>
                                <span class="category-date-primary">
                                    {{
                                        optional(
                                            $category->created_at
                                        )->format('d M Y')
                                        ?? 'N/A'
                                    }}
                                </span>

                                <span class="category-date-secondary">
                                    {{
                                        optional(
                                            $category->created_at
                                        )->format('h:i A')
                                        ?? ''
                                    }}
                                </span>
                            </td>

                            <td>
                                @if((int) $category->status === 1)
                                    <span class="category-status category-status-active">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Active
                                    </span>
                                @else
                                    <span class="category-status category-status-inactive">
                                        <i class="bi bi-x-circle-fill"></i>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div
                                    class="category-row-menu"
                                    x-data="{ open: false }"
                                    @click.outside="open = false"
                                >
                                    <button
                                        type="button"
                                        class="category-row-trigger"
                                        @click="open = !open"
                                        title="Category actions"
                                    >
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>

                                    <div
                                        x-cloak
                                        x-show="open"
                                        x-transition
                                        class="category-row-dropdown"
                                    >
                                        <a
                                            href="{{ route(
                                                'categories.edit',
                                                $category
                                            ) }}"
                                            class="category-row-link"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            Edit Category
                                        </a>

                                        <div class="category-row-divider"></div>

                                        <button
                                            type="button"
                                            class="category-row-link delete"
                                            @click="
                                                deleteOpen = true;
                                                deleteUrl = @js(
                                                    route(
                                                        'categories.destroy',
                                                        $category
                                                    )
                                                );
                                                deleteName = @js(
                                                    $category->name
                                                );
                                                deleteCount = {{
                                                    (int) (
                                                        $category
                                                            ->products_count
                                                        ?? 0
                                                    )
                                                }};
                                                open = false;
                                            "
                                        >
                                            <i class="bi bi-trash"></i>
                                            Delete Category
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="7"
                                class="category-empty"
                            >
                                <div class="category-empty-icon">
                                    <i class="bi bi-folder-x"></i>
                                </div>

                                <strong>No categories found</strong>

                                <span>
                                    Change the filters or add a new category.
                                </span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </section>

    {{-- Pagination --}}
    @if($categories->total() > 0)
        <section class="category-pagination">

            <div class="category-result-summary">
                Showing

                <strong>
                    {{ $categories->firstItem() ?? 0 }}
                </strong>

                –

                <strong>
                    {{ $categories->lastItem() ?? 0 }}
                </strong>

                of

                <strong>
                    {{ $categories->total() }}
                </strong>

                categories
            </div>

            @if($categories->hasPages())
                <div>
                    {{ $categories->withQueryString()->links() }}
                </div>
            @endif

        </section>
    @endif

    {{-- Delete Modal --}}
    <div
        x-cloak
        x-show="deleteOpen"
        x-transition.opacity
        class="category-modal-overlay"
        @click.self="deleteOpen = false"
    >
        <div
            class="category-delete-modal"
            x-transition.scale
        >
            <div class="category-delete-icon">
                <i class="bi bi-trash3"></i>
            </div>

            <h3>Delete this category?</h3>

            <p>
                You are about to delete
                <strong x-text="deleteName"></strong>.
                This action cannot be undone.
            </p>

            <div class="category-delete-warning">
                <template x-if="deleteCount > 0">
                    <span>
                        <i class="bi bi-exclamation-triangle"></i>

                        This category contains
                        <strong x-text="deleteCount"></strong>
                        product(s). It cannot be deleted until those
                        products are moved to another category.
                    </span>
                </template>

                <template x-if="deleteCount === 0">
                    <span>
                        <i class="bi bi-info-circle"></i>

                        This category currently has no linked products.
                    </span>
                </template>
            </div>

            <div class="category-modal-actions">
                <button
                    type="button"
                    class="category-modal-cancel"
                    @click="deleteOpen = false"
                >
                    Cancel
                </button>

                <form
                    method="POST"
                    :action="deleteUrl"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="category-modal-delete"
                    >
                        <i class="bi bi-trash"></i>
                        Delete Category
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

</x-app-layout>