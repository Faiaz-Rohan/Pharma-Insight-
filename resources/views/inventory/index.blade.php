<x-app-layout>

    @php
        $allUrl = route(
            'inventory.index',
            request()->except([
                'stock_status',
                'expiry_status',
                'page',
            ])
        );

        $inStockUrl = route(
            'inventory.index',
            array_merge(
                request()->except([
                    'stock_status',
                    'expiry_status',
                    'page',
                ]),
                ['stock_status' => 'in_stock']
            )
        );

        $lowStockUrl = route(
            'inventory.index',
            array_merge(
                request()->except([
                    'stock_status',
                    'expiry_status',
                    'page',
                ]),
                ['stock_status' => 'low_stock']
            )
        );

        $outOfStockUrl = route(
            'inventory.index',
            array_merge(
                request()->except([
                    'stock_status',
                    'expiry_status',
                    'page',
                ]),
                ['stock_status' => 'out_of_stock']
            )
        );

        $expiredUrl = route(
            'inventory.index',
            array_merge(
                request()->except([
                    'stock_status',
                    'expiry_status',
                    'page',
                ]),
                ['expiry_status' => 'expired']
            )
        );

        $nearExpiryUrl = route(
            'inventory.index',
            array_merge(
                request()->except([
                    'stock_status',
                    'expiry_status',
                    'page',
                ]),
                ['expiry_status' => 'near_expiry']
            )
        );

        $categoryOptions = ['' => 'All Categories'];

        foreach ($categories as $category) {
            $categoryOptions[$category->id] = $category->name;
        }

        $inventoryFilters = [
            [
                'type' => 'search',
                'name' => 'search',
                'label' => 'Search',
                'value' => request('search'),
                'placeholder' =>
                    'Product, code, generic or batch...',
                'icon' => 'bi-search',
                'class' => 'app-filter-field--wide',
            ],
            [
                'type' => 'select',
                'name' => 'category_id',
                'label' => 'Category',
                'value' => request('category_id'),
                'options' => $categoryOptions,
            ],
            [
                'type' => 'select',
                'name' => 'stock_status',
                'label' => 'Stock',
                'value' => request('stock_status'),
                'options' => [
                    '' => 'All Stock Status',
                    'in_stock' => 'In Stock',
                    'low_stock' => 'Low Stock',
                    'out_of_stock' => 'Out of Stock',
                ],
            ],
            [
                'type' => 'select',
                'name' => 'expiry_status',
                'label' => 'Expiry',
                'value' => request('expiry_status'),
                'options' => [
                    '' => 'All Expiry Status',
                    'valid' => 'Valid',
                    'near_expiry' => 'Near Expiry',
                    'expired' => 'Expired',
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
                    'stock_high' => 'Highest Stock',
                    'stock_low' => 'Lowest Stock',
                    'expiry_soon' => 'Expiry Soon',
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

    <div
        class="stock-pro-page"
        x-data="{
            deleteOpen: false,
            deleteUrl: '',
            deleteBatch: ''
        }"
        @keydown.escape.window="deleteOpen = false"
    >

        <section class="stock-pro-header">

            <div class="stock-pro-heading">

                <h1>
                    <span class="stock-pro-heading-icon">
                        <i class="bi bi-boxes"></i>
                    </span>

                    Stock Management
                </h1>

                <p>
                    Monitor inventory batches, stock levels
                    and medicine expiry information.
                </p>

            </div>

            <div class="stock-pro-header-actions">

                <button
                    type="button"
                    class="stock-pro-secondary-btn"
                    onclick="window.print()"
                >
                    <i class="bi bi-printer"></i>
                    Print List
                </button>

                <a
                    href="{{ route('inventory.create') }}"
                    class="stock-pro-primary-btn"
                >
                    <i class="bi bi-plus-lg"></i>
                    Add Inventory Batch
                </a>

            </div>

        </section>

        @if(session('success'))

            <div class="stock-pro-flash stock-pro-flash-success">
                <div class="stock-pro-flash-content">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>

        @endif

        @if(session('error'))

            <div class="stock-pro-flash stock-pro-flash-error">
                <div class="stock-pro-flash-content">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>

        @endif

        <section class="stock-summary-grid">

            <article class="stock-summary-card stock-summary-indigo">

                <div class="stock-summary-top">
                    <span class="stock-summary-label">
                        Total Stock Units
                    </span>

                    <span class="stock-summary-icon">
                        <i class="bi bi-boxes"></i>
                    </span>
                </div>

                <div class="stock-summary-value">
                    {{ number_format($totalStockUnits) }}
                </div>

            </article>

            <article class="stock-summary-card stock-summary-cyan">

                <div class="stock-summary-top">
                    <span class="stock-summary-label">
                        Inventory Products
                    </span>

                    <span class="stock-summary-icon">
                        <i class="bi bi-capsule-pill"></i>
                    </span>
                </div>

                <div class="stock-summary-value">
                    {{ number_format($productsInInventory) }}
                </div>

            </article>

            <article class="stock-summary-card stock-summary-orange">

                <div class="stock-summary-top">
                    <span class="stock-summary-label">
                        Low Stock Batches
                    </span>

                    <span class="stock-summary-icon">
                        <i class="bi bi-graph-down-arrow"></i>
                    </span>
                </div>

                <div class="stock-summary-value">
                    {{ number_format($lowStockBatches) }}
                </div>

            </article>

            <article class="stock-summary-card stock-summary-rose">

                <div class="stock-summary-top">
                    <span class="stock-summary-label">
                        Expiry Risk
                    </span>

                    <span class="stock-summary-icon">
                        <i class="bi bi-calendar2-x"></i>
                    </span>
                </div>

                <div class="stock-summary-value">
                    {{
                        number_format(
                            $expiredBatches + $nearExpiryBatches
                        )
                    }}
                </div>

            </article>

        </section>

        <nav class="stock-status-navigation">

            <a
                href="{{ $allUrl }}"
                class="stock-status-tab {{
                    !request()->filled('stock_status')
                    && !request()->filled('expiry_status')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-grid"></i>
                All

                <span class="stock-status-tab-count">
                    {{ number_format($totalInventoryBatches) }}
                </span>
            </a>

            <a
                href="{{ $inStockUrl }}"
                class="stock-status-tab {{
                    request('stock_status') === 'in_stock'
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-check-circle"></i>
                In Stock

                <span class="stock-status-tab-count">
                    {{ number_format($inStockBatches) }}
                </span>
            </a>

            <a
                href="{{ $lowStockUrl }}"
                class="stock-status-tab {{
                    request('stock_status') === 'low_stock'
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-exclamation-circle"></i>
                Low Stock

                <span class="stock-status-tab-count">
                    {{ number_format($lowStockBatches) }}
                </span>
            </a>

            <a
                href="{{ $outOfStockUrl }}"
                class="stock-status-tab {{
                    request('stock_status') === 'out_of_stock'
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-x-circle"></i>
                Out of Stock

                <span class="stock-status-tab-count">
                    {{ number_format($outOfStockBatches) }}
                </span>
            </a>

            <a
                href="{{ $nearExpiryUrl }}"
                class="stock-status-tab {{
                    request('expiry_status') === 'near_expiry'
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-hourglass-split"></i>
                Near Expiry

                <span class="stock-status-tab-count">
                    {{ number_format($nearExpiryBatches) }}
                </span>
            </a>

            <a
                href="{{ $expiredUrl }}"
                class="stock-status-tab {{
                    request('expiry_status') === 'expired'
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-calendar-x"></i>
                Expired

                <span class="stock-status-tab-count">
                    {{ number_format($expiredBatches) }}
                </span>
            </a>

        </nav>

        <x-filter-bar
            :action="route('inventory.index')"
            :reset-url="route('inventory.index')"
            :filters="$inventoryFilters"
            title="Inventory Filters"
        />

        <section class="stock-table-card">

            <div class="stock-table-heading">

                <div>
                    <h2>Inventory Batches</h2>
                    <p>
                        Batch-wise stock quantity and expiry tracking.
                    </p>
                </div>

                <span>
                    {{ number_format($inventories->total()) }}
                    records
                </span>

            </div>

            <div class="stock-table-wrapper">

                <table class="stock-professional-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Batch</th>
                            <th>Expiry Date</th>
                            <th>Stock</th>
                            <th>Reorder</th>
                            <th>Stock Status</th>
                            <th>Expiry Status</th>
                            <th style="text-align:right;">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($inventories as $inventory)

                            @php
                                $product = $inventory->product;

                                $reorderLevel =
                                    $product
                                    && $product->reorder_level > 0
                                        ? $product->reorder_level
                                        : 10;

                                $stock = (int) $inventory->current_stock;

                                $expiryDate =
                                    $inventory->expiry_date
                                        ? $inventory->expiry_date->copy()
                                        : null;

                                $isExpired =
                                    $expiryDate
                                    && $expiryDate->isBefore(
                                        now()->startOfDay()
                                    );

                                $isNearExpiry =
                                    $expiryDate
                                    && !$isExpired
                                    && $expiryDate->isBefore(
                                        now()
                                            ->addDays(90)
                                            ->endOfDay()
                                    );

                                $daysRemaining =
                                    $expiryDate
                                        ? now()
                                            ->startOfDay()
                                            ->diffInDays(
                                                $expiryDate,
                                                false
                                            )
                                        : null;
                            @endphp

                            <tr>

                                <td>
                                    <span class="stock-row-number">
                                        {{
                                            ($inventories->firstItem() ?? 1)
                                            + $loop->index
                                        }}
                                    </span>
                                </td>

                                <td>

                                    <div class="stock-product-profile">

                                        <span class="stock-product-avatar">
                                            <i class="bi bi-capsule"></i>
                                        </span>

                                        <span>

                                            <span class="stock-product-name">
                                                {{
                                                    $product?->product_name
                                                    ?? 'Product Not Found'
                                                }}
                                            </span>

                                            <span class="stock-product-meta">
                                                {{
                                                    $product?->product_code
                                                    ?? 'No code'
                                                }}

                                                @if($product?->strength)
                                                    · {{ $product->strength }}
                                                @endif
                                            </span>

                                        </span>

                                    </div>

                                </td>

                                <td>
                                    <span class="stock-category-badge">
                                        {{
                                            $product?->category?->name
                                            ?? 'Uncategorized'
                                        }}
                                    </span>
                                </td>

                                <td>
                                    <span class="stock-batch-code">
                                        {{ $inventory->batch_no }}
                                    </span>
                                </td>

                                <td>

                                    @if($expiryDate)

                                        <span class="stock-date-primary">
                                            {{ $expiryDate->format('d M Y') }}
                                        </span>

                                        <span class="stock-date-secondary">

                                            @if($isExpired)
                                                Expired
                                                {{ abs($daysRemaining) }}
                                                days ago
                                            @else
                                                {{ $daysRemaining }}
                                                days remaining
                                            @endif

                                        </span>

                                    @else

                                        <span class="stock-muted">
                                            Not available
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    <span class="stock-quantity">
                                        {{ number_format($stock) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="stock-reorder-value">
                                        {{ number_format($reorderLevel) }}
                                    </span>
                                </td>

                                <td>

                                    @if($stock <= 0)

                                        <span class="stock-status stock-status-danger">
                                            <i class="bi bi-x-circle-fill"></i>
                                            Out of Stock
                                        </span>

                                    @elseif($stock <= $reorderLevel)

                                        <span class="stock-status stock-status-warning">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            Low Stock
                                        </span>

                                    @else

                                        <span class="stock-status stock-status-success">
                                            <i class="bi bi-check-circle-fill"></i>
                                            In Stock
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if($isExpired)

                                        <span class="stock-status stock-status-danger">
                                            <i class="bi bi-calendar-x-fill"></i>
                                            Expired
                                        </span>

                                    @elseif($isNearExpiry)

                                        <span class="stock-status stock-status-warning">
                                            <i class="bi bi-clock-fill"></i>
                                            Near Expiry
                                        </span>

                                    @else

                                        <span class="stock-status stock-status-valid">
                                            <i class="bi bi-calendar-check-fill"></i>
                                            Valid
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div
                                        class="stock-row-menu"
                                        x-data="{ open: false }"
                                        @click.outside="open = false"
                                    >

                                        <button
                                            type="button"
                                            class="stock-row-menu-trigger"
                                            @click="open = !open"
                                            title="More actions"
                                        >
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                        <div
                                            x-cloak
                                            x-show="open"
                                            x-transition
                                            class="stock-row-dropdown"
                                        >

                                            <a
                                                href="{{ route(
                                                    'inventory.edit',
                                                    $inventory
                                                ) }}"
                                                class="stock-row-dropdown-link"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                                Edit Batch
                                            </a>

                                            <div class="stock-row-dropdown-divider"></div>

                                            <button
                                                type="button"
                                                class="stock-row-dropdown-link delete"
                                                @click="
                                                    deleteOpen = true;
                                                    deleteUrl = @js(
                                                        route(
                                                            'inventory.destroy',
                                                            $inventory
                                                        )
                                                    );
                                                    deleteBatch = @js(
                                                        $inventory->batch_no
                                                    );
                                                    open = false;
                                                "
                                            >
                                                <i class="bi bi-trash"></i>
                                                Delete Batch
                                            </button>

                                        </div>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="10"
                                    class="stock-empty-state"
                                >

                                    <div class="stock-empty-icon">
                                        <i class="bi bi-box-seam"></i>
                                    </div>

                                    <strong>
                                        No inventory records found
                                    </strong>

                                    <span>
                                        Change the filters or add a new batch.
                                    </span>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        @if($inventories->total() > 0)

            <section class="stock-pagination-bar">

                <div class="stock-result-summary">
                    Showing

                    <strong>
                        {{ $inventories->firstItem() ?? 0 }}
                    </strong>

                    –

                    <strong>
                        {{ $inventories->lastItem() ?? 0 }}
                    </strong>

                    of

                    <strong>
                        {{ $inventories->total() }}
                    </strong>

                    batches
                </div>

                @if($inventories->hasPages())

                    <div>
                        {{
                            $inventories
                                ->withQueryString()
                                ->links()
                        }}
                    </div>

                @endif

            </section>

        @endif

        <div
            x-cloak
            x-show="deleteOpen"
            x-transition.opacity
            class="stock-modal-overlay"
            @click.self="deleteOpen = false"
        >

            <div
                class="stock-delete-modal"
                x-transition.scale
            >

                <div class="stock-delete-modal-icon">
                    <i class="bi bi-trash3"></i>
                </div>

                <h3>Delete this inventory batch?</h3>

                <p>
                    You are about to delete batch
                    <strong x-text="deleteBatch"></strong>.
                </p>

                <div class="stock-delete-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    Only a batch with zero stock can be deleted.
                </div>

                <div class="stock-modal-actions">

                    <button
                        type="button"
                        class="stock-modal-cancel"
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
                            class="stock-modal-delete"
                        >
                            <i class="bi bi-trash"></i>
                            Delete Batch
                        </button>
                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>