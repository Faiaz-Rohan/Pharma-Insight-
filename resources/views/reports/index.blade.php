<x-app-layout>

@include('layouts.sidebar')

<style>

.main-content{

  

    padding:30px;

    background:#f8fafc;

    min-height:100vh;

}

.page-header{

    background:white;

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

.report-grid{

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:25px;

}

.report-card{

    background:white;

    border-radius:18px;

    padding:30px;

    box-shadow:0 4px 15px rgba(0,0,0,.08);

    transition:.3s;

    text-decoration:none;

    color:#0f172a;

}

.report-card:hover{

    transform:translateY(-8px);

    box-shadow:0 18px 35px rgba(0,0,0,.15);

}

.report-icon{

    width:65px;

    height:65px;

    border-radius:15px;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:28px;

    color:white;

    margin-bottom:20px;

}

.blue{

    background:#2563eb;

}

.green{

    background:#16a34a;

}

.orange{

    background:#ea580c;

}

.red{

    background:#dc2626;

}

.report-card h3{

    margin:0;

    font-size:24px;

}

.report-card p{

    color:#64748b;

    margin:15px 0;

}

.open-btn{

    color:#2563eb;

    font-weight:bold;

}

@media(max-width:768px){

.report-grid{

grid-template-columns:1fr;

}

.main-content{

margin-left:0;

}
.stats-grid{

    display:grid;

    grid-template-columns:repeat(4,1fr);

    gap:20px;

    margin-bottom:30px;

}

.stats-card{

    background:white;

    border-radius:15px;

    padding:25px;

    box-shadow:0 4px 15px rgba(0,0,0,.08);

    transition:.3s;

}

.stats-card:hover{

    transform:translateY(-5px);

}

.stats-card h4{

    color:#64748b;

    margin-bottom:12px;

}

.stats-card h2{

    color:#2563eb;

    font-size:32px;

    margin:0;

}

@media(max-width:992px){

.stats-grid{

grid-template-columns:repeat(2,1fr);

}

}

@media(max-width:768px){

.stats-grid{

grid-template-columns:1fr;

}

}
}

</style>

<div class="main-content">

<div class="page-header">

<h2>

<i class="bi bi-bar-chart-fill"></i>

Reports Dashboard

</h2>

<p>

Generate Sales, Inventory and Analytics Reports

</p>


</div>




<div class="report-grid">

<a href="{{ route('reports.sales') }}" class="report-card">

    <div class="report-icon blue">

        <i class="bi bi-graph-up-arrow"></i>

    </div>

    <h3>Sales Report</h3>

    <p>

        View sales history, payment status, revenue summary and filter reports by date.

    </p>

    <span class="open-btn">

        Open Report →

    </span>

</a>



<a href="{{ route('reports.inventory') }}" class="report-card">

    <div class="report-icon green">

        <i class="bi bi-box-seam-fill"></i>

    </div>

    <h3>Inventory Report</h3>

    <p>

        Monitor stock quantity, batches and expiry information for all products.

    </p>

    <span class="open-btn">

        Open Report →

    </span>

</a>



<a href="{{ route('reports.lowStock') }}" class="report-card">

    <div class="report-icon orange">

        <i class="bi bi-exclamation-triangle-fill"></i>

    </div>

    <h3>Low Stock Report</h3>

    <p>

        Identify products that have reached their reorder level and require restocking.

    </p>

    <span class="open-btn">

        Open Report →

    </span>

</a>



<a href="{{ route('reports.expired') }}" class="report-card">

    <div class="report-icon red">

        <i class="bi bi-calendar-x-fill"></i>

    </div>

    <h3>Expired Products</h3>

    <p>

        View expired medicines and products that are no longer suitable for sale.

    </p>

    <span class="open-btn">

        Open Report →

    </span>

</a>

</div>

</div>

</x-app-layout>