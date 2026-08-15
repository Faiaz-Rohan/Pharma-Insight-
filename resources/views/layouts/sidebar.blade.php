<style>
    .sidebar {
        background:
            radial-gradient(circle at top left, rgba(37, 99, 235, 0.22), transparent 28%),
            linear-gradient(180deg, #0f172a 0%, #111c35 100%);
        padding: 18px 14px;
        color: #ffffff;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
        scrollbar-color: #475569 transparent;
    }

    .sidebar::-webkit-scrollbar {
        width: 5px;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: #475569;
        border-radius: 999px;
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        min-height: 54px;
        margin-bottom: 18px;
        padding: 8px 10px;
    }

    .sidebar-brand-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 12px;
        background: linear-gradient(135deg, #2563eb, #06b6d4);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        box-shadow: 0 8px 22px rgba(37, 99, 235, 0.35);
    }

    .sidebar-brand-text strong {
        display: block;
        color: #ffffff;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.2;
    }

    .sidebar-brand-text small {
        display: block;
        margin-top: 3px;
        color: #94a3b8;
        font-size: 10px;
    }

    .sidebar-menu {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 3px;
    }

    .sidebar-section {
        margin: 17px 10px 7px;
        color: #64748b;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .sidebar-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 11px;
        min-height: 44px;
        padding: 10px 12px;
        border-radius: 10px;
        color: #cbd5e1;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: 0.2s ease;
    }

    .sidebar-link:hover {
        background: rgba(255, 255, 255, 0.07);
        color: #ffffff;
        transform: translateX(2px);
    }

    .sidebar-link.active-link {
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: #ffffff;
        box-shadow: 0 7px 20px rgba(37, 99, 235, 0.28);
    }

    .sidebar-link.active-link::before {
        content: "";
        position: absolute;
        left: -14px;
        width: 4px;
        height: 24px;
        border-radius: 0 5px 5px 0;
        background: #60a5fa;
    }

    .sidebar-link i {
        width: 21px;
        flex-shrink: 0;
        text-align: center;
        font-size: 15px;
    }

    .sidebar-footer {
        margin-top: 18px;
        padding: 14px 11px;
        border: 1px solid rgba(148, 163, 184, 0.15);
        border-radius: 12px;
        background: rgba(15, 23, 42, 0.45);
    }

    .sidebar-footer strong {
        display: block;
        color: #e2e8f0;
        font-size: 12px;
    }

    .sidebar-footer span {
        display: block;
        margin-top: 4px;
        color: #64748b;
        font-size: 10px;
    }
</style>

<aside class="sidebar">

    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <i class="bi bi-capsule-pill"></i>
        </div>

        <div class="sidebar-brand-text">
            <strong>PharmaInsight</strong>
            <small>Pharmaceutical MIS</small>
        </div>
    </div>

    <nav class="sidebar-menu">

        {{-- Dashboard --}}
        <div class="sidebar-section">Overview</div>

        <a
            href="{{ route('dashboard') }}"
            class="sidebar-link {{ request()->routeIs('dashboard') ? 'active-link' : '' }}"
        >
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>

        {{-- Sales --}}
        @if(auth()->user()->hasRole(
            'Super Admin',
            'Admin',
            'Sales Manager',
            'Medical Representative'
        ))
            <div class="sidebar-section">Sales Operations</div>

            <a
                href="{{ route('sales.index') }}"
                class="sidebar-link {{ request()->routeIs('sales.*') ? 'active-link' : '' }}"
            >
                <i class="bi bi-cart-check"></i>
                <span>Sales & Invoices</span>
            </a>
        @endif

        {{-- Catalogue --}}
        @if(auth()->user()->hasRole(
            'Super Admin',
            'Admin',
            'Sales Manager',
            'Inventory Manager'
        ))
            <div class="sidebar-section">Catalogue</div>

            <a
                href="{{ route('products.index') }}"
                class="sidebar-link {{ request()->routeIs('products.*') ? 'active-link' : '' }}"
            >
                <i class="bi bi-capsule"></i>
                <span>Products</span>
            </a>

            <a
                href="{{ route('categories.index') }}"
                class="sidebar-link {{ request()->routeIs('categories.*') ? 'active-link' : '' }}"
            >
                <i class="bi bi-tags"></i>
                <span>Categories</span>
            </a>

            <div class="sidebar-section">Inventory</div>

            <a
                href="{{ route('inventory.index') }}"
                class="sidebar-link {{ request()->routeIs('inventory.*') ? 'active-link' : '' }}"
            >
                <i class="bi bi-box-seam"></i>
                <span>Stock Management</span>
            </a>
        @endif

        <div class="sidebar-section">

    <div class="sidebar-section-title">
        STOREFRONT
    </div>

    <a
        href="{{ route('store-banners.index') }}"
        class="sidebar-link
            {{ request()->routeIs('store-banners.*')
                ? 'active'
                : '' }}"
    >
        <i class="bi bi-images"></i>

        <span>
            Store Banners
        </span>
    </a>

</div>

        {{-- CRM --}}
        @if(auth()->user()->hasRole(
            'Super Admin',
            'Admin',
            'Sales Manager'
        ))
            <div class="sidebar-section">CRM</div>

            <a
                href="{{ route('customers.index') }}"
                class="sidebar-link {{ request()->routeIs('customers.*') ? 'active-link' : '' }}"
            >
                <i class="bi bi-people"></i>
                <span>Customers</span>
            </a>

            <a
                href="{{ route('medical-representatives.index') }}"
                class="sidebar-link {{ request()->routeIs('medical-representatives.*') ? 'active-link' : '' }}"
            >
                <i class="bi bi-person-badge"></i>
                <span>Medical Representatives</span>
            </a>

            <a
                href="{{ route('territories.index') }}"
                class="sidebar-link {{ request()->routeIs('territories.*') ? 'active-link' : '' }}"
            >
                <i class="bi bi-geo-alt"></i>
                <span>Territories</span>
            </a>
        @endif

        {{-- Reports --}}
        @if(auth()->user()->hasRole(
            'Super Admin',
            'Admin',
            'MIS Executive'
        ))
            <div class="sidebar-section">Analytics</div>

            <a
                href="{{ route('reports.index') }}"
                class="sidebar-link {{ request()->routeIs('reports.*') ? 'active-link' : '' }}"
            >
                <i class="bi bi-bar-chart-line"></i>
                <span>MIS Reports</span>
            </a>
        @endif

    </nav>

    <div class="sidebar-footer">
        <strong>PharmaInsight v1.0</strong>
        <span>Sales, Inventory & MIS Platform</span>
    </div>

</aside>