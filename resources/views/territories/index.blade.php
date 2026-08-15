
<x-app-layout>

@include('layouts.sidebar')

<style>

.main-content{
    
    padding:30px;
    background:#f8fafc;
    min-height:100vh;
    box-sizing:border-box;
}

.page-header{
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.page-header h2{
    margin:0;
    font-size:30px;
    color:#0f172a;
}

.page-header p{
    margin-top:8px;
    color:#64748b;
}

.toolbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.btn-primary{
    background:#2563eb;
    color:#fff;
    text-decoration:none;
    padding:12px 20px;
    border-radius:10px;
    font-weight:600;
}

.btn-primary:hover{
    background:#1d4ed8;
}

.search-form{
    display:flex;
    gap:10px;
}

.search-form input{
    width:300px;
    padding:12px;
    border:1px solid #cbd5e1;
    border-radius:10px;
}

.search-form button{
    background:#2563eb;
    color:#fff;
    border:none;
    padding:12px 20px;
    border-radius:10px;
    cursor:pointer;
}

.search-form button:hover{
    background:#1d4ed8;
}

.table-card{
    background:#fff;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
    overflow-x:auto;
}

.data-table{
    width:100%;
    border-collapse:collapse;
}

.data-table thead{
    background:#1e40af;
    color:#fff;
}

.data-table th,
.data-table td{
    padding:15px;
    text-align:center;
}

.data-table tbody tr{
    border-bottom:1px solid #e2e8f0;
}

.data-table tbody tr:hover{
    background:#f8fafc;
}

.status{
    background:#dcfce7;
    color:#166534;
    padding:5px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.action-buttons{
    display:flex;
    justify-content:center;
    gap:10px;
}

.btn-edit{
    width:75px;
    height:36px;
    background:#2563eb;
    color:#fff;
    border-radius:8px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
}

.btn-edit:hover{
    background:#1d4ed8;
}

.btn-delete{
    width:75px;
    height:36px;
    background:#dc2626;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:13px;
    font-weight:600;
}

.btn-delete:hover{
    background:#b91c1c;
}

</style>

<div class="main-content">

    <div class="page-header">
        <h2>🗺 Territory Management</h2>
        <p>Manage all Sales Territories</p>
    </div>

    <div class="toolbar">

        <a href="{{ route('territories.create') }}" class="btn-primary">
            + Add Territory
        </a>

        <form method="GET"
              action="{{ route('territories.index') }}"
              class="search-form">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search Territory...">

            <button type="submit">
                Search
            </button>

        </form>

    </div>

    <div class="table-card">

        <table class="data-table">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Territory</th>
                    <th>Division</th>
                    <th>District</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            @forelse($territories as $territory)

                <tr>

                    <td>{{ $territory->id }}</td>

                    <td>{{ $territory->territory_name }}</td>

                    <td>{{ $territory->division }}</td>

                    <td>{{ $territory->district }}</td>

                    <td>
                        <span class="status">
                            Active
                        </span>
                    </td>

                    <td>

                        <div class="action-buttons">

                            <a href="{{ route('territories.edit',$territory->id) }}"
                               class="btn-edit">
                                Edit
                            </a>

                            <form action="{{ route('territories.destroy',$territory->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn-delete"
                                    type="submit"
                                    onclick="return confirm('Delete Territory?')">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" style="padding:30px;">

                        No Territory Found

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@isset($inventory)
    @if($inventory->current_stock <= 20)

    <span style="
    background:#fee2e2;
    color:#dc2626;
    padding:6px 12px;
    border-radius:20px;
    font-weight:600;
    ">
    Low Stock
    </span>

    @elseif($inventory->current_stock <= 80)

    <span style="
    background:#fef3c7;
    color:#d97706;
    padding:6px 12px;
    border-radius:20px;
    font-weight:600;
    ">
    Medium
    </span>

    @else

    <span style="
    background:#dcfce7;
    color:#16a34a;
    padding:6px 12px;
    border-radius:20px;
    font-weight:600;
    ">
    Available
    </span>

    @endif
@endisset
</x-app-layout>

