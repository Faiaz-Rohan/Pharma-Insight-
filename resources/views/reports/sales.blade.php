<x-app-layout>

@include('layouts.sidebar')

<style>

.main-content{

   

    padding:30px;

    background:#f8fafc;

    min-height:100vh;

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

    color:#0f172a;

    font-size:30px;

}

.page-header p{

    color:#64748b;

    margin-top:8px;

}

.filter-card{

    background:white;

    padding:20px;

    border-radius:15px;

    box-shadow:0 4px 15px rgba(0,0,0,.08);

    margin-bottom:20px;

}

.filter-grid{

    display:grid;

    grid-template-columns:repeat(5,1fr);

    gap:15px;

}

.form-control{

    width:100%;

    padding:12px;

    border:1px solid #cbd5e1;

    border-radius:10px;

    outline:none;

}

.form-control:focus{

    border-color:#2563eb;

}

.btn-filter{

    background:#2563eb;

    color:#fff;

    border:none;

    padding:12px;

    border-radius:10px;

    cursor:pointer;

    font-weight:600;

}

.summary{

    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:20px;

    margin-bottom:20px;

}

.summary-card{

    background:white;

    border-radius:15px;

    padding:25px;

    box-shadow:0 4px 15px rgba(0,0,0,.08);

}

.summary-card h4{

    margin:0;

    color:#64748b;

}

.summary-card h2{

    margin-top:15px;

    color:#2563eb;

}

.table-card{

    background:white;

    border-radius:15px;

    overflow:hidden;

    box-shadow:0 4px 15px rgba(0,0,0,.08);

}

table{

    width:100%;

    border-collapse:collapse;

}

thead{

    background:#1e40af;

    color:white;

}

th,td{

    padding:15px;

    text-align:center;

}

tbody tr{

    border-bottom:1px solid #e2e8f0;

}

tbody tr:hover{

    background:#f8fafc;

}

.paid{

    background:#dcfce7;

    color:#15803d;

    padding:6px 12px;

    border-radius:20px;

}

.pending{

    background:#fee2e2;

    color:#dc2626;

    padding:6px 12px;

    border-radius:20px;

}

</style>

<div class="main-content">

<div class="page-header">

<h2>

<i class="bi bi-bar-chart-fill"></i>

Sales Report

</h2>

<p>

Sales Analytics & Revenue Report

</p>

</div>
<div class="filter-card">

<form
    action="{{ route('reports.sales') }}"
    method="GET">

<div class="filter-grid">

<div>

<label style="font-weight:600;">From Date</label>

<input
    type="date"
    name="from_date"
    value="{{ request('from_date') }}"
    class="form-control">

</div>

<div>

<label style="font-weight:600;">To Date</label>

<input
    type="date"
    name="to_date"
    value="{{ request('to_date') }}"
    class="form-control">

</div>

<div>

<label style="font-weight:600;">Payment Status</label>

<select
    name="payment_status"
    class="form-control">

<option value="">All</option>

<option
value="Paid"
{{ request('payment_status')=='Paid' ? 'selected' : '' }}>

Paid

</option>

<option
value="Pending"
{{ request('payment_status')=='Pending' ? 'selected' : '' }}>

Pending

</option>

</select>

</div>

<div>

<label style="font-weight:600;">Territory</label>

<select
    name="territory_id"
    class="form-control">

<option value="">

All Territory

</option>

@foreach($territories as $territory)

<option
value="{{ $territory->id }}"
{{ request('territory_id')==$territory->id ? 'selected' : '' }}>

{{ $territory->territory_name }}

</option>

@endforeach

</select>

</div>

<div>

<label style="font-weight:600;">Medical Representative</label>

<select
    name="mr_id"
    class="form-control">

<option value="">

All MR

</option>

@foreach($mrs as $mr)

<option
value="{{ $mr->id }}"
{{ request('mr_id')==$mr->id ? 'selected' : '' }}>

{{ $mr->mr_name }}

</option>

@endforeach

</select>

</div>

</div>

<div style="margin-top:20px;display:flex;gap:10px;">

<button
type="submit"
class="btn-filter">

<i class="bi bi-funnel-fill"></i>

Generate Report

</button>

<a
href="{{ route('reports.sales') }}"
class="btn-filter"
style="background:#64748b;text-decoration:none;display:inline-block;">

<i class="bi bi-arrow-clockwise"></i>

Reset

</a>

</div>

</form>

</div>
<div class="summary">

    <div class="summary-card">

        <h4>

            <i class="bi bi-cash-stack"></i>

            Total Revenue

        </h4>

        <h2>

            ৳ {{ number_format($totalRevenue,2) }}

        </h2>

    </div>

    <div class="summary-card">

        <h4>

            <i class="bi bi-receipt"></i>

            Total Invoices

        </h4>

        <h2>

            {{ $totalInvoices }}

        </h2>

    </div>

    <div class="summary-card">

        <h4>

            <i class="bi bi-graph-up-arrow"></i>

            Average Sale

        </h4>

        <h2>

            ৳ {{ number_format($averageSale,2) }}

        </h2>

    </div>

</div>
<div class="table-card">

<table>

<thead>

<tr>

<th>Invoice No</th>

<th>Medical Representative</th>

<th>Territory</th>

<th>Sale Date</th>

<th>Payment</th>

<th>Subtotal</th>

<th>Discount</th>

<th>Grand Total</th>

</tr>

</thead>

<tbody>

@forelse($sales as $sale)

<tr>

<td>

{{ $sale->invoice_no }}

</td>

<td>

{{ optional($sale->medicalRepresentative)->name ?? 'N/A' }}

</td>

<td>

{{ optional($sale->territory)->territory_name ?? 'N/A' }}

</td>

<td>

{{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}

</td>

<td>

@if($sale->payment_status=='Paid')

<span class="paid">

Paid

</span>

@else

<span class="pending">

Pending

</span>

@endif

</td>

<td>

৳ {{ number_format($sale->subtotal,2) }}

</td>

<td>

৳ {{ number_format($sale->discount,2) }}

</td>

<td>

<strong>

৳ {{ number_format($sale->grand_total,2) }}

</strong>

</td>

</tr>

@empty

<tr>

<td colspan="8" style="padding:40px;">

No Sales Report Found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</x-app-layout>