<x-app-layout>

    @include('layouts.sidebar')

    <style>
        .main-content {
            margin-left: 250px;
            padding: 30px;
            background: #f8fafc;
            min-height: 100vh;
        }

        .page-header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
            margin-bottom:20px;
        }

      .cards{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-bottom:25px;
}

.card{
    background:#fff;
    border-radius:16px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
    transition:all .35s ease;
    cursor:pointer;
    position:relative;
    overflow:hidden;
}

.card::before{
    content:'';
    position:absolute;
    left:0;
    top:0;
    width:5px;
    height:100%;
    background:#2563eb;
    transition:.35s;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 18px 35px rgba(37,99,235,.18);
}

.card:hover::before{
    width:100%;
    opacity:.05;
}

.card .icon{
    font-size:38px;
    transition:.35s;
}

.card:hover .icon{
    transform:rotate(-8deg) scale(1.15);
}

.card h2{
    margin:15px 0 8px;
    font-size:32px;
    font-weight:700;
    color:#0f172a;
    transition:.35s;
}

.card:hover h2{
    color:#2563eb;
}

.card p{
    color:#64748b;
    margin:0;
    font-size:15px;
}

        .toolbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }

        .search-form{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .search-form input{
            min-width: 220px;
    padding: 10px 15px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    background: #ffffff;
        }
        .search-form select{
           min-width:180px;
    padding:10px 42px 10px 15px;
    border:1px solid #d1d5db;
    border-radius:8px;
    background:#fff;

    appearance:none;
    -webkit-appearance:none;
    -moz-appearance:none;

    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%2364748b' viewBox='0 0 16 16'%3E%3Cpath d='M1.5 5.5l6 6 6-6' stroke='%2364748b' stroke-width='2' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");

    background-repeat:no-repeat;
    background-position:right 15px center;
    background-size:14px;
}
        

        .search-form button{
            background:#2563eb;
            color:white;
            border:none;
            padding:10px 18px;
            border-radius:8px;
            cursor:pointer;
        }

        .table-card{
            background:white;
            border-radius:15px;
            box-shadow:0 4px 15px rgba(0,0,0,.08);
            overflow:hidden;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        thead{
            background:#2563eb;
            color:white;
        }

        th,td{
            padding:15px;
            text-align:center;
            border-bottom:1px solid #e2e8f0;
        }

        tbody tr:hover{
            background:#f8fafc;
        }

        .badge-success{
            background:#dcfce7;
            color:#15803d;
            padding:5px 12px;
            border-radius:20px;
        }

        .badge-danger{
            background:#fee2e2;
            color:#dc2626;
            padding:5px 12px;
            border-radius:20px;
        }
       .reset-button{
        display:inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 18px;
        border:1px solid #cbd5e1;
        border-radius:8px;
        background:#fffff;
        color:#475569;
        text-decoration:none; 
        front-weight:500;
        transition:0.2s ease;
       }
       .reset-button:hover{
        background:#f1f5f9;
        color:#0f172a;
       }
    </style>

    <div class="main-content">

        <div class="page-header">
            <h2>📦 Inventory Report</h2>
            <p>Inventory Management Report</p>
        </div>

        {{-- KPI Cards --}}

        <div class="cards">

            <div class="card">
                <h2>{{ $totalProducts }}</h2>
                <p>Total Products</p>
            </div>

            <div class="card">
                <h2>{{ $totalStock }}</h2>
                <p>Total Stock</p>
            </div>

            <div class="card">
                <h2>৳{{ number_format($inventoryValue,2) }}</h2>
                <p>Inventory Value</p>
            </div>

            <div class="card">
                <h2>{{ $lowStock }}</h2>
                <p>Low Stock</p>
            </div>

        </div>

        {{-- Search + Category Filter --}}

        {{-- Search + Category + Stock Filter --}}

<div class="toolbar">

    <form
        method="GET"
        action="{{ route('reports.inventory') }}"
        class="search-form"
    >

        {{-- Product Search --}}
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search Product..."
        >

        {{-- Category Filter --}}
        <select name="category">

            <option value="">All Categories</option>

            @foreach($categories as $category)

                <option
                    value="{{ $category->id }}"
                    {{ request('category') == $category->id ? 'selected' : '' }}
                >
                    {{ $category->name }}
                </option>

            @endforeach

        </select>

        {{-- Stock Status Filter --}}
        <select name="stock_status">

            <option value="">All Stock</option>

            <option
                value="low"
                {{ request('stock_status') === 'low' ? 'selected' : '' }}
            >
                Low Stock
            </option>

        </select>
{{-- Expiry Filter --}}
<select name="expiry">

    <option value="">All Expiry</option>

    <option
        value="30"
        {{ request('expiry') === '30' ? 'selected' : '' }}
    >
        Expire Within 30 Days
    </option>

    <option
        value="60"
        {{ request('expiry') === '60' ? 'selected' : '' }}
    >
        Expire Within 60 Days
    </option>

    <option
        value="expired"
        {{ request('expiry') === 'expired' ? 'selected' : '' }}
    >
        Expired Products
    </option>

</select>
        <button type="submit">
            Search
        </button>

        <a
            href="{{ route('reports.inventory') }}"
            class="reset-button"
        >
            Reset
        </a>

    </form>

</div>

        {{-- Table --}}

        <div class="table-card">

            <table>

                <thead>

                <tr>

                    <th>Code</th>

                    <th>Product</th>

                    <th>Category</th>

                    <th>Batch</th>

                    <th>Expiry</th>

                    <th>Stock</th>

                    <th>Price</th>

                    <th>Status</th>

                    <th>Value</th>

                </tr>

                </thead>

                <tbody>

                @foreach($inventories as $inventory)

                    <tr>

                        <td>{{ $inventory->product->product_code }}</td>

                        <td>{{ $inventory->product->product_name }}</td>

                        <td>{{ $inventory->product->category->name }}</td>

                        <td>{{ $inventory->batch_no }}</td>

                        <td>{{ $inventory->expiry_date }}</td>

                        <td>{{ $inventory->current_stock }}</td>

                        <td>

                            ৳{{ number_format($inventory->product->unit_price,2) }}

                        </td>

                        <td>

                            @if($inventory->current_stock <= $inventory->product->reorder_level)

                                <span class="badge-danger">

                                    Low Stock

                                </span>

                            @else

                                <span class="badge-success">

                                    In Stock

                                </span>

                            @endif

                        </td>

                        <td>

                            ৳{{ number_format($inventory->current_stock * $inventory->product->unit_price,2) }}

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>





            
            <div style="padding:20px">

                {{ $inventories->links() }}

            </div>

        </div>

    </div>

</x-app-layout>