<x-app-layout>

{{-- Product List Page --}}

@php
    $totalProducts = $totalProducts ?? $products->total();

    $activeProducts = $activeProducts ?? 0;
    $inactiveProducts = $inactiveProducts ?? 0;
    $averagePrice = $averagePrice ?? 0;

    $hasFilters =
        request()->filled('search')
        || request()->filled('category_id')
        || request()->filled('status')
        || request('sort', 'latest') !== 'latest'
        || request('per_page', 10) != 10;

    $allProductsUrl = route(
        'products.index',
        request()->except(['status', 'page'])
    );

    $activeProductsUrl = route(
        'products.index',
        array_merge(
            request()->except(['status', 'page']),
            ['status' => 1]
        )
    );

    $inactiveProductsUrl = route(
        'products.index',
        array_merge(
            request()->except(['status', 'page']),
            ['status' => 0]
        )
    );

    $categoryOptions = ['' => 'All Categories'];

    foreach ($categories as $category) {
        $categoryOptions[$category->id] =
            $category->name;
    }

    $productFilters = [
        [
            'type' => 'search',
            'name' => 'search',
            'label' => 'Search',
            'value' => request('search'),
            'placeholder' =>
                'Name, code, generic or manufacturer...',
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
                'name_asc' => 'Name A–Z',
                'name_desc' => 'Name Z–A',
                'price_high' => 'Highest Price',
                'price_low' => 'Lowest Price',
            ],
        ],
    ];
@endphp


<div
    class="product-pro-page"
    x-data="{
        filtersOpen: {{ $hasFilters ? 'true' : 'false' }},

        activeMenuId: null,
        actionMenuDropUp: false,

        deleteOpen: false,
        deleteUrl: '',
        deleteName: '',

        toggleActionMenu(productId, trigger) {
            if (this.activeMenuId === productId) {
                this.activeMenuId = null;
                return;
            }

            if (!trigger) {
                return;
            }

            const rect =
                trigger.getBoundingClientRect();

            this.actionMenuDropUp =
                (window.innerHeight - rect.bottom) < 150;

            this.activeMenuId = productId;
        },

        closeActionMenu() {
            this.activeMenuId = null;
        }
    }"

    @keydown.escape.window="
        closeActionMenu();
        deleteOpen = false;
    "

    @resize.window="
        closeActionMenu();
    "
>

    {{-- Page Header --}}
    <section class="product-pro-header">

        <div class="product-pro-heading">
            <h1>
                <span class="product-pro-heading-icon">
                    <i class="bi bi-capsule"></i>
                </span>

                Products Catalogue
            </h1>

            <p>
                Manage pharmaceutical products, pricing and catalogue details.
            </p>
        </div>

        <div class="product-pro-header-actions">
            <a
                href="{{ route('products.create') }}"
                class="product-primary-button"
            >
                <i class="bi bi-plus-lg"></i>
                Add New Product
            </a>
        </div>

    </section>


    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="product-flash product-flash-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="product-flash product-flash-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ session('error') }}
        </div>
    @endif


    {{-- Summary Cards --}}
    <section class="product-summary-grid">

        <article class="product-summary-card product-summary-teal">
            <div class="product-summary-top">
                <span class="product-summary-label">
                    Total Products
                </span>

                <span class="product-summary-icon">
                    <i class="bi bi-capsule-pill"></i>
                </span>
            </div>

            <div class="product-summary-value">
                {{ number_format($totalProducts) }}
            </div>
        </article>


        <article class="product-summary-card product-summary-green">
            <div class="product-summary-top">
                <span class="product-summary-label">
                    Active Products
                </span>

                <span class="product-summary-icon">
                    <i class="bi bi-check-circle"></i>
                </span>
            </div>

            <div class="product-summary-value">
                {{ number_format($activeProducts) }}
            </div>
        </article>


        <article class="product-summary-card product-summary-red">
            <div class="product-summary-top">
                <span class="product-summary-label">
                    Inactive Products
                </span>

                <span class="product-summary-icon">
                    <i class="bi bi-x-circle"></i>
                </span>
            </div>

            <div class="product-summary-value">
                {{ number_format($inactiveProducts) }}
            </div>
        </article>


        <article class="product-summary-card product-summary-purple">
            <div class="product-summary-top">
                <span class="product-summary-label">
                    Average Unit Price
                </span>

                <span class="product-summary-icon">
                    <i class="bi bi-cash-stack"></i>
                </span>
            </div>

            <div class="product-summary-value">
                ৳ {{ number_format($averagePrice, 2) }}
            </div>
        </article>

    </section>


    {{-- Status Tabs --}}
    <nav class="product-status-tabs">

        <a
            href="{{ $allProductsUrl }}"
            class="product-status-tab {{ !request()->filled('status') ? 'active' : '' }}"
        >
            <i class="bi bi-grid"></i>

            All

            <span class="product-status-count">
                {{ $totalProducts }}
            </span>
        </a>


        <a
            href="{{ $activeProductsUrl }}"
            class="product-status-tab {{ request('status') === '1' ? 'active' : '' }}"
        >
            <i class="bi bi-check-circle"></i>

            Active

            <span class="product-status-count">
                {{ $activeProducts }}
            </span>
        </a>


        <a
            href="{{ $inactiveProductsUrl }}"
            class="product-status-tab {{ request('status') === '0' ? 'active' : '' }}"
        >
            <i class="bi bi-x-circle"></i>

            Inactive

            <span class="product-status-count">
                {{ $inactiveProducts }}
            </span>
        </a>

    </nav>


    {{-- Product Filters --}}
    <x-filter-bar
        :action="route('products.index')"
        :reset-url="route('products.index')"
        :filters="$productFilters"
        title="Product Filters"
    />


    {{-- Product Table --}}
    <section class="product-table-card">

        <div class="product-table-wrapper">

            <table class="product-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Code</th>
                        <th>Category</th>
                        <th>Dosage / Strength</th>
                        <th>Manufacturer</th>
                        <th>Pack Size</th>
                        <th>Unit Price</th>
                        <th>Reorder</th>
                        <th>Status</th>
                        <th class="product-actions-column">
                            Actions
                        </th>
                    </tr>
                </thead>


                <tbody>

                    @forelse ($products as $product)

                        @php
                            $categoryName =
                                $product->category->category_name
                                ?? $product->category->name
                                ?? 'Uncategorized';
                        @endphp


                        <tr>

                            {{-- Number --}}
                            <td>
                                {{
                                    ($products->firstItem() ?? 1)
                                    + $loop->index
                                }}
                            </td>


                            {{-- Product --}}
                            <td>
                                <div class="product-profile">

                                    <span class="product-avatar">
                                        <i class="bi bi-capsule"></i>
                                    </span>

                                    <span class="product-profile-copy">

                                        <span
                                            class="product-name"
                                            title="{{ $product->product_name }}"
                                        >
                                            {{ $product->product_name }}
                                        </span>

                                        <span
                                            class="product-generic"
                                            title="{{ $product->generic_name ?: 'Generic name not added' }}"
                                        >
                                            {{
                                                $product->generic_name
                                                ?: 'Generic name not added'
                                            }}
                                        </span>

                                    </span>

                                </div>
                            </td>


                            {{-- Code --}}
                            <td>
                                <span class="product-code">
                                    {{ $product->product_code }}
                                </span>
                            </td>


                            {{-- Category --}}
                            <td>
                                <span
                                    class="product-category"
                                    title="{{ $categoryName }}"
                                >
                                    <i class="bi bi-tag"></i>
                                    {{ $categoryName }}
                                </span>
                            </td>


                            {{-- Dosage / Strength --}}
                            <td>
                                <span
                                    class="product-detail-primary"
                                    title="{{ $product->dosage_form ?: 'N/A' }}"
                                >
                                    {{
                                        $product->dosage_form
                                        ?: 'N/A'
                                    }}
                                </span>

                                <span
                                    class="product-detail-secondary"
                                    title="{{ $product->strength ?: 'Strength not added' }}"
                                >
                                    {{
                                        $product->strength
                                        ?: 'Strength not added'
                                    }}
                                </span>
                            </td>


                            {{-- Manufacturer --}}
                            <td>
                                <span
                                    class="product-detail-primary"
                                    title="{{ $product->manufacturer ?: 'N/A' }}"
                                >
                                    {{
                                        $product->manufacturer
                                        ?: 'N/A'
                                    }}
                                </span>
                            </td>


                            {{-- Pack Size --}}
                            <td>
                                <span
                                    class="product-pack-size"
                                    title="{{ $product->pack_size ?: 'N/A' }}"
                                >
                                    {{
                                        $product->pack_size
                                        ?: 'N/A'
                                    }}
                                </span>
                            </td>


                            {{-- Unit Price --}}
                            <td>
                                <span class="product-price">
                                    ৳ {{
                                        number_format(
                                            $product->unit_price ?? 0,
                                            2
                                        )
                                    }}
                                </span>
                            </td>


                            {{-- Reorder --}}
                            <td>
                                <span class="product-reorder">
                                    {{
                                        $product->reorder_level
                                        ?? 0
                                    }}
                                </span>
                            </td>


                            {{-- Status --}}
                            <td>

                                @if ((int) $product->status === 1)

                                    <span
                                        class="
                                            product-status
                                            product-status-active
                                        "
                                    >
                                        <i class="bi bi-check-circle-fill"></i>
                                        Active
                                    </span>

                                @else

                                    <span
                                        class="
                                            product-status
                                            product-status-inactive
                                        "
                                    >
                                        <i class="bi bi-x-circle-fill"></i>
                                        Inactive
                                    </span>

                                @endif

                            </td>


                            {{-- Actions --}}
                            <td class="product-actions-column">

                                <div class="product-row-menu">

                                    <button
                                        type="button"
                                        class="product-row-trigger"

                                        @click.stop="
                                            toggleActionMenu(
                                                @js($product->id),
                                                $el
                                            )
                                        "

                                        title="Product actions"
                                        aria-label="Product actions"
                                    >
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>


                                    <div
                                        x-cloak

                                        x-show="
                                            activeMenuId
                                            === @js($product->id)
                                        "

                                        x-transition.opacity

                                        class="product-row-dropdown"

                                        :class="{
                                            'product-row-dropdown--up':
                                                actionMenuDropUp
                                        }"

                                        @click.outside="
                                            closeActionMenu()
                                        "
                                    >

                                        {{-- Edit Product --}}
                                        <a
                                            href="{{ route(
                                                'products.edit',
                                                $product
                                            ) }}"

                                            class="product-row-link"

                                            @click="
                                                closeActionMenu()
                                            "
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            Edit Product
                                        </a>


                                        <div
                                            class="product-row-divider"
                                        ></div>


                                        {{-- Delete Product --}}
                                        <button
                                            type="button"

                                            class="
                                                product-row-link
                                                delete
                                            "

                                            @click="
                                                deleteOpen = true;

                                                deleteUrl = @js(
                                                    route(
                                                        'products.destroy',
                                                        $product
                                                    )
                                                );

                                                deleteName = @js(
                                                    $product->product_name
                                                );

                                                closeActionMenu();
                                            "
                                        >
                                            <i class="bi bi-trash"></i>
                                            Delete Product
                                        </button>

                                    </div>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="11"
                                class="product-empty"
                            >
                                <div class="product-empty-icon">
                                    <i class="bi bi-capsule"></i>
                                </div>

                                <strong>
                                    No products found
                                </strong>

                                <span>
                                    Change the filters or add a new product.
                                </span>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- Pagination --}}
    @if ($products->total() > 0)

        <section class="product-pagination">

            <div class="product-result-summary">

                Showing

                <strong>
                    {{ $products->firstItem() ?? 0 }}
                </strong>

                –

                <strong>
                    {{ $products->lastItem() ?? 0 }}
                </strong>

                of

                <strong>
                    {{ $products->total() }}
                </strong>

                products

            </div>


            @if ($products->hasPages())

                <div>
                    {{
                        $products
                            ->withQueryString()
                            ->links()
                    }}
                </div>

            @endif

        </section>

    @endif


    {{-- Delete Confirmation Modal --}}
    <div
        x-cloak
        x-show="deleteOpen"
        x-transition.opacity

        class="product-modal-overlay"

        @click.self="
            deleteOpen = false
        "
    >

        <div
            class="product-delete-modal"
            x-transition.scale
        >

            <div class="product-delete-icon">
                <i class="bi bi-trash3"></i>
            </div>


            <h3>
                Delete this product?
            </h3>


            <p>
                You are about to delete

                <strong
                    x-text="deleteName"
                ></strong>.

                This action cannot be undone.
            </p>


            <div class="product-delete-warning">
                <i class="bi bi-exclamation-triangle"></i>

                Products connected to sales or inventory
                may not be deletable.
            </div>


            <div class="product-modal-actions">

                <button
                    type="button"
                    class="product-modal-cancel"

                    @click="
                        deleteOpen = false
                    "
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
                        class="product-modal-delete"
                    >
                        <i class="bi bi-trash"></i>
                        Delete Product
                    </button>
                </form>

            </div>

        </div>

    </div>

</div>

</x-app-layout>