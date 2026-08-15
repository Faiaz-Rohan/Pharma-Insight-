<x-app-layout>

<style>
    .mr-page {
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 0;
    }

    .mr-page-header {
        margin-bottom: 24px;
        padding: 24px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, 0.06);
    }

    .mr-page-header h2 {
        margin: 0;
        color: #0f172a;
        font-size: 28px;
        font-weight: 700;
    }

    .mr-page-header p {
        margin: 7px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .mr-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .mr-toolbar-left,
    .mr-toolbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .mr-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 11px 18px;
        border-radius: 10px;
        background: #2563eb;
        color: #ffffff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 6px 15px rgba(37, 99, 235, 0.20);
    }

    .mr-add-btn:hover {
        background: #1d4ed8;
        color: #ffffff;
    }

    .mr-search-form {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
    }

    .mr-search-form input {
        width: 280px;
        height: 42px;
        padding: 0 13px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
        color: #0f172a;
        font-size: 13px;
        outline: none;
    }

    .mr-search-form input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
    }

    .mr-search-form button {
        height: 42px;
        padding: 0 18px;
        border: none;
        border-radius: 10px;
        background: #2563eb;
        color: #ffffff;
        cursor: pointer;
        font-size: 13px;
        font-weight: 700;
    }

    .mr-table-card {
        width: 100%;
        max-width: 100%;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, 0.06);
    }

    .mr-table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .mr-table {
        width: 100%;
        min-width: 1180px;
        border-collapse: collapse;
    }

    .mr-table thead {
        background: #2446b8;
        color: #ffffff;
    }

    .mr-table th {
        padding: 14px;
        text-align: center;
        white-space: nowrap;
        font-size: 13px;
        font-weight: 700;
    }

    .mr-table td {
        padding: 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
        text-align: center;
        vertical-align: middle;
        font-size: 13px;
    }

    .mr-table tbody tr:hover {
        background: #f8fafc;
    }

    .mr-email {
        max-width: 190px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .mr-action-column {
        min-width: 180px;
    }

    .mr-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
    }

    .mr-actions form {
        margin: 0;
    }

    .mr-action-btn {
        width: 74px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 8px;
        color: #ffffff;
        text-decoration: none;
        cursor: pointer;
        font-size: 12px;
        font-weight: 700;
    }

    .mr-edit-btn {
        background: #2563eb;
    }

    .mr-delete-btn {
        background: #dc2626;
    }

    .mr-empty {
        padding: 35px !important;
        color: #64748b !important;
        text-align: center !important;
    }

    .mr-pagination {
        margin-top: 18px;
    }

    @media (max-width: 768px) {
        .mr-page-header {
            padding: 18px;
        }

        .mr-page-header h2 {
            font-size: 23px;
        }

        .mr-toolbar,
        .mr-toolbar-left,
        .mr-toolbar-right {
            flex-direction: column;
            align-items: stretch;
        }

        .mr-search-form {
            width: 100%;
        }

        .mr-search-form input {
            width: 100%;
            flex: 1;
        }
    }
</style>

<div class="mr-page">

    <div class="mr-page-header">
        <h2>
            <i class="bi bi-person-badge"></i>
            Medical Representatives
        </h2>

        <p>Manage field sales representatives and assigned territories.</p>
    </div>

    <div class="mr-toolbar">

        <div class="mr-toolbar-left">
            <a
                href="{{ route('medical-representatives.create') }}"
                class="mr-add-btn"
            >
                <i class="bi bi-person-plus"></i>
                Add MR
            </a>
        </div>

        <div class="mr-toolbar-right">

            <form
                method="GET"
                action="{{ route('medical-representatives.index') }}"
                class="mr-search-form"
            >
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search MR..."
                >

                <button type="submit">
                    <i class="bi bi-search"></i>
                    Search
                </button>
            </form>

            <x-per-page />

        </div>

    </div>

    <div class="mr-table-card">
        <div class="mr-table-wrapper">

            <table class="mr-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Employee Code</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Territory</th>
                        <th>Target</th>
                        <th>Joining Date</th>
                        <th class="mr-action-column">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($mrs as $mr)
                        <tr>
                            <td>{{ $mr->id }}</td>

                            <td>{{ $mr->employee_code }}</td>

                            <td>{{ $mr->name }}</td>

                            <td>{{ $mr->phone }}</td>

                            <td
                                class="mr-email"
                                title="{{ $mr->email }}"
                            >
                                {{ $mr->email }}
                            </td>

                            <td>
                                {{ $mr->territory->territory_name ?? 'N/A' }}
                            </td>

                            <td>
                                ৳ {{ number_format(
                                    $mr->target_amount ?? 0,
                                    2
                                ) }}
                            </td>

                            <td>{{ $mr->joining_date }}</td>

                            <td class="mr-action-column">
                                <div class="mr-actions">

                                    <a
                                        href="{{ route(
                                            'medical-representatives.edit',
                                            $mr->id
                                        ) }}"
                                        class="mr-action-btn mr-edit-btn"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route(
                                            'medical-representatives.destroy',
                                            $mr->id
                                        ) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="mr-action-btn mr-delete-btn"
                                            onclick="return confirm('Delete this Medical Representative?')"
                                        >
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="mr-empty">
                                No Medical Representatives Found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    <div class="mr-pagination">
        <x-pagination :data="$mrs" />
    </div>

</div>

</x-app-layout>