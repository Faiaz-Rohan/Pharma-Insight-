@php
    $pageTitle = match (true) {
        request()->routeIs('dashboard') => 'Dashboard',
        request()->routeIs('products.*') => 'Product Management',
        request()->routeIs('categories.*') => 'Category Management',
        request()->routeIs('inventory.*') => 'Inventory Management',
        request()->routeIs('sales.*') => 'Sales & Invoices',
        request()->routeIs('customers.*') => 'Customer Management',
        request()->routeIs('medical-representatives.*') => 'Medical Representatives',
        request()->routeIs('territories.*') => 'Territory Management',
        request()->routeIs('reports.*') => 'MIS Reports',
        request()->routeIs('profile.*') => 'My Profile',
        default => 'PharmaInsight',
    };

    $pageSubtitle = match (true) {
        request()->routeIs('dashboard') => 'Business performance and operational overview',
        request()->routeIs('products.*') => 'Manage pharmaceutical products and pricing',
        request()->routeIs('categories.*') => 'Organize your product catalogue',
        request()->routeIs('inventory.*') => 'Track stock, batches and expiry information',
        request()->routeIs('sales.*') => 'Manage sales transactions and invoices',
        request()->routeIs('customers.*') => 'Manage customer records and relationships',
        request()->routeIs('medical-representatives.*') => 'Manage field sales representatives',
        request()->routeIs('territories.*') => 'Manage sales territories and coverage',
        request()->routeIs('reports.*') => 'Review operational and analytical reports',
        request()->routeIs('profile.*') => 'Manage personal information and security',
        default => 'Pharmaceutical Sales, Inventory & MIS Platform',
    };

    $canCreateSale = auth()->user()->hasRole(
        'Super Admin',
        'Admin',
        'Sales Manager',
        'Medical Representative'
    );

    $canManageCatalogue = auth()->user()->hasRole(
        'Super Admin',
        'Admin',
        'Sales Manager',
        'Inventory Manager'
    );

    $canManageCustomers = auth()->user()->hasRole(
        'Super Admin',
        'Admin',
        'Sales Manager'
    );
@endphp

<style>
    [x-cloak] {
        display: none !important;
    }

    .topbar {
        background: rgba(255, 255, 255, 0.97);
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 0 24px;
        backdrop-filter: blur(12px);
    }

    .topbar-left {
        min-width: 0;
        flex: 1;
    }

    .topbar-page-title {
        margin: 0;
        color: #0f172a;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.2;
    }

    .topbar-page-subtitle {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 11px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .topbar-center {
        width: min(380px, 35vw);
    }

    .topbar-search-form {
        position: relative;
        width: 100%;
        margin: 0;
    }

    .topbar-search-icon {
        position: absolute;
        top: 50%;
        left: 13px;
        color: #94a3b8;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .topbar-search-input {
        width: 100%;
        height: 40px;
        padding: 0 15px 0 39px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 12px;
        outline: none;
        transition: 0.2s;
    }

    .topbar-search-input:focus {
        border-color: #60a5fa;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
    }

    .topbar-actions {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        gap: 8px;
    }

    .topbar-action-wrapper,
    .profile-dropdown-wrapper {
        position: relative;
    }

    .quick-create-btn {
        height: 40px;
        border: none;
        border-radius: 10px;
        background: #2563eb;
        color: #ffffff;
        padding: 0 14px;
        display: flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 700;
        transition: 0.2s;
    }

    .quick-create-btn:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .topbar-icon-btn {
        position: relative;
        width: 40px;
        height: 40px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.2s;
    }

    .topbar-icon-btn:hover {
        background: #f8fafc;
        color: #2563eb;
    }

    .notification-dot {
        position: absolute;
        top: 7px;
        right: 7px;
        width: 8px;
        height: 8px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        background: #ef4444;
    }

    .topbar-dropdown {
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        z-index: 1300;
        width: 250px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        background: #ffffff;
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.15);
    }

    .quick-menu {
        padding: 8px;
    }

    .quick-menu-title {
        padding: 8px 10px 6px;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .quick-menu-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 11px;
        border-radius: 9px;
        color: #334155;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: 0.2s;
    }

    .quick-menu-link:hover {
        background: #eff6ff;
        color: #2563eb;
    }

    .quick-menu-link i {
        width: 20px;
        text-align: center;
        font-size: 16px;
    }

    .profile-trigger {
        border: none;
        border-radius: 11px;
        background: transparent;
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 5px 8px;
        cursor: pointer;
        transition: 0.2s;
    }

    .profile-trigger:hover {
        background: #f1f5f9;
    }

    .profile-avatar {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb, #06b6d4);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
    }

    .profile-basic-info {
        min-width: 0;
        max-width: 150px;
        text-align: left;
    }

    .profile-basic-info strong {
        display: block;
        overflow: hidden;
        color: #0f172a;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .profile-basic-info span {
        display: block;
        margin-top: 2px;
        color: #64748b;
        font-size: 10px;
    }

    .profile-dropdown {
        width: 290px;
    }

    .profile-dropdown-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 17px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .profile-dropdown-header-info {
        min-width: 0;
        flex: 1;
    }

    .profile-dropdown-header-info strong {
        display: block;
        color: #0f172a;
        font-size: 13px;
    }

    .profile-dropdown-header-info small {
        display: block;
        margin-top: 3px;
        overflow: hidden;
        color: #64748b;
        font-size: 10px;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .role-badge {
        display: inline-block;
        margin-top: 7px;
        padding: 3px 8px;
        border-radius: 999px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 9px;
        font-weight: 700;
    }

    .profile-menu {
        padding: 8px;
    }

    .profile-menu-link {
        width: 100%;
        border: none;
        border-radius: 9px;
        background: transparent;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 11px;
        text-align: left;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .profile-menu-link:hover {
        background: #eff6ff;
        color: #2563eb;
    }

    .profile-menu-link.logout-link {
        color: #dc2626;
    }

    .profile-menu-link.logout-link:hover {
        background: #fef2f2;
    }

    .profile-menu-divider {
        margin: 6px 0;
        border-top: 1px solid #e2e8f0;
    }

    .profile-logout-form {
        margin: 0;
    }

    .rotate-180 {
        transform: rotate(180deg);
    }

    @media (max-width: 1100px) {
        .topbar-center {
            display: none;
        }
    }

    @media (max-width: 720px) {
        .topbar {
            padding: 0 12px;
        }

        .topbar-page-subtitle,
        .profile-basic-info,
        .quick-create-label {
            display: none;
        }

        .quick-create-btn {
            width: 40px;
            padding: 0;
            justify-content: center;
        }
    }
</style>

<header
    class="topbar"
    x-data="{
        quickOpen: false,
        profileOpen: false
    }"
    @keydown.escape.window="
        quickOpen = false;
        profileOpen = false;
    "
>
    <div class="topbar-left">
        <h3 class="topbar-page-title">{{ $pageTitle }}</h3>
        <p class="topbar-page-subtitle">{{ $pageSubtitle }}</p>
    </div>

    @if($canManageCatalogue)
        <div class="topbar-center">
            <form
                method="GET"
                action="{{ route('products.index') }}"
                class="topbar-search-form"
            >
                <i class="bi bi-search topbar-search-icon"></i>

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    class="topbar-search-input"
                    placeholder="Search products by name or code..."
                >
            </form>
        </div>
    @endif

    <div class="topbar-actions">

        @if($canCreateSale || $canManageCatalogue || $canManageCustomers)
            <div
                class="topbar-action-wrapper"
                @click.outside="quickOpen = false"
            >
                <button
                    type="button"
                    class="quick-create-btn"
                    @click="
                        quickOpen = !quickOpen;
                        profileOpen = false;
                    "
                >
                    <i class="bi bi-plus-lg"></i>
                    <span class="quick-create-label">Quick Create</span>
                </button>

                <div
                    x-cloak
                    x-show="quickOpen"
                    x-transition
                    class="topbar-dropdown"
                >
                    <div class="quick-menu">
                        <div class="quick-menu-title">
                            Create New
                        </div>

                        @if($canCreateSale)
                            <a
                                href="{{ route('sales.create') }}"
                                class="quick-menu-link"
                            >
                                <i class="bi bi-cart-plus"></i>
                                <span>New Sale</span>
                            </a>
                        @endif

                        @if($canManageCatalogue)
                            <a
                                href="{{ route('products.create') }}"
                                class="quick-menu-link"
                            >
                                <i class="bi bi-capsule"></i>
                                <span>Add Product</span>
                            </a>

                            <a
                                href="{{ route('inventory.create') }}"
                                class="quick-menu-link"
                            >
                                <i class="bi bi-box-arrow-in-down"></i>
                                <span>Stock Entry</span>
                            </a>
                        @endif

                        @if($canManageCustomers)
                            <a
                                href="{{ route('customers.create') }}"
                                class="quick-menu-link"
                            >
                                <i class="bi bi-person-plus"></i>
                                <span>Add Customer</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <button
            type="button"
            class="topbar-icon-btn"
            title="Notifications"
        >
            <i class="bi bi-bell"></i>
            <span class="notification-dot"></span>
        </button>

        <div
            class="profile-dropdown-wrapper"
            @click.outside="profileOpen = false"
        >
            <button
                type="button"
                class="profile-trigger"
                @click="
                    profileOpen = !profileOpen;
                    quickOpen = false;
                "
            >
                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="profile-basic-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->role?->name ?? 'No Role' }}</span>
                </div>

                <i
                    class="bi bi-chevron-down"
                    :class="{ 'rotate-180': profileOpen }"
                ></i>
            </button>

            <div
                x-cloak
                x-show="profileOpen"
                x-transition
                class="topbar-dropdown profile-dropdown"
            >
                <div class="profile-dropdown-header">
                    <div class="profile-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="profile-dropdown-header-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->email }}</small>

                        <span class="role-badge">
                            {{ auth()->user()->role?->name ?? 'No Role' }}
                        </span>
                    </div>
                </div>

                <div class="profile-menu">
                    <a
                        href="{{ route('profile.edit') }}"
                        class="profile-menu-link"
                    >
                        <i class="bi bi-person-circle"></i>
                        <span>My Profile</span>
                    </a>

                    <a
                        href="{{ route('profile.edit') }}#change-password"
                        class="profile-menu-link"
                    >
                        <i class="bi bi-shield-lock"></i>
                        <span>Change Password</span>
                    </a>

                    <div class="profile-menu-divider"></div>

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                        class="profile-logout-form"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="profile-menu-link logout-link"
                        >
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</header>