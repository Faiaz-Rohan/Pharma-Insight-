
<x-app-layout>

@include('layouts.sidebar')

<style>

.main-content{
    
    padding:30px;
    background:#f8fafc;
    min-height:100vh;
    box-sizing:border-box;
}

.form-card{
    max-width:700px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
}

.form-card h2{
    margin-bottom:25px;
    color:#0f172a;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#334155;
}

.form-group input{
    width:100%;
    padding:12px;
    border:1px solid #cbd5e1;
    border-radius:10px;
    box-sizing:border-box;
}

.btn-save{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
}

.btn-save:hover{
    background:#1d4ed8;
}

.btn-back{
    background:#64748b;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:10px;
    margin-left:10px;
}

.btn-back:hover{
    background:#475569;
}

</style>

<div class="main-content">

    <div class="form-card">

        <h2>🗺 Add New Territory</h2>

        <form action="{{ route('territories.store') }}" method="POST">

            @csrf

            <div class="form-group">

                <label>Territory Name</label>

                <input
                    type="text"
                    name="territory_name"
                    placeholder="Enter Territory Name"
                    required>

            </div>

            <div class="form-group">

                <label>Division</label>

                <input
                    type="text"
                    name="division"
                    placeholder="Enter Division"
                    required>

            </div>

            <div class="form-group">

                <label>District</label>

                <input
                    type="text"
                    name="district"
                    placeholder="Enter District">

            </div>

            <button
                type="submit"
                class="btn-save">

                Save Territory

            </button>

            <a href="{{ route('territories.index') }}"
               class="btn-back">

                Back

            </a>

        </form>

    </div>

</div>

</x-app-layout>
