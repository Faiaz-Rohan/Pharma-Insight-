<x-app-layout>

    @include('layouts.sidebar')

    <style>
        .main-content {
            
            padding: 30px;
            background: #f8fafc;
            min-height: 100vh;
        }

        .page-header {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
            margin-bottom: 25px;
        }

        .page-header h2 {
            margin: 0;
            font-size: 30px;
            color: #0f172a;
        }

        .page-header p {
            margin-top: 8px;
            color: #64748b;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
            padding: 12px 22px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
        }

        .search-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-form input {
            width: 300px;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
        }

        .search-form input:focus {
            border-color: #2563eb;
        }

        .search-form button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }

        .per-page-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .per_page {
            font-weight: 600;
            color: #0f172a;
        }

        .per-page-wrapper select {
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #fff;
            color: #0f172a;
            min-width: 90px;
        }

        .pagination {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
            list-style: none;
            padding: 0;
            margin: 0;
            flex-wrap: wrap;
        }

        .pagination li a,
        .pagination li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            text-decoration: none;
            color: #0f172a;
            background: #fff;
        }

        .pagination .active span {
            background: #2563eb;
            color: #fff;
            border-color: #2563eb;
        }

        .pagination li a:hover {
            background: #eff6ff;
        }

        .table-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead {
            background: #1e40af;
            color: white;
        }

        .data-table th {}

        .data-table td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .data-table tbody tr:hover {
            background: #f8fafc;
        }

        .status-active {
            background: #dcfce7;
            color: #15803d;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .status-inactive {
            background: #fee2e2;
            color: #dc2626;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .alert-success {
            margin: 20px;
            padding: 12px 16px;
            background: #dcfce7;
            color: #166534;
            border-radius: 10px;
            font-weight: 600;
        }

        .no-data-row td {
            padding: 45px 15px;
            text-align: center;
            color: #475569;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .search-form input {
                width: 100%;
            }
        }

        .edit-btn {

            background: #2563eb;

            color: #fff;

            padding: 8px 15px;

            border-radius: 8px;

            text-decoration: none;

            font-size: 14px;

            font-weight: 600;

            display: inline-flex;

            align-items: center;

            gap: 6px;

            transition: .3s;

        }

        .edit-btn:hover {

            background: #1d4ed8;

        }
    </style>

    <div class="main-content">
        <div class="page-header">
            <h2>
                <i class="bi bi-people-fill">Customers Management</i>

            </h2>
            <p>Manage Pharmacy, Hospital, Clinic & Distributor Customers</p>
        </div>





        <div class="toolbar">
            <a href="{{ route('customers.create') }}" class="btn-primary">
                + Add Customer
            </a>


            <form method="GET" action="{{ route('customers.index') }}" class="search-form">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Customer...">
                <button type="submit">Search</button>


            </form>
            <x-per-page />
        </div>

        <div class="table-card">
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="data-table">
                <thead>
                    <tr>

                        <th>Code</th>

                        <th>Customer</th>

                        <th>Type</th>

                        <th>Phone</th>

                        <th>City</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>
                </thead>
                <tbody>

                    @forelse($customers as $customer)

                        <tr>

                            <td>{{ $customer->customer_code }}</td>

                            <td>{{ $customer->customer_name }}</td>

                            <td>{{ $customer->customerType?->customer_type_name ?? '' }}</td>

                            <td>{{ $customer->phone_number }}</td>

                            <td>{{ $customer->city }}</td>

                            <td>

                                @if($customer->status)

                                    <span class="status-active">

                                        Active

                                    </span>

                                @else

                                    <span class="status-inactive">

                                        Inactive

                                    </span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('customers.edit', $customer->id) }}" class="edit-btn">

                                    <i class="bi bi-pencil-square"></i>

                                    Edit

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr class="no-data-row">

                            <td colspan="7">

                                No Customer Found. Try adjusting your search or add a new customer.

                            </td>

                        </tr>

                    @endforelse

                </tbody>
            </table>

            {{-- <x-pagination :data="$customers" /> --}}
        </div>
        
        {{ $customers->links() }}
    </div>
</x-app-layout>