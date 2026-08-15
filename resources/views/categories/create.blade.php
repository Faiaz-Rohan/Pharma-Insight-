<x-app-layout>

@include('layouts.sidebar')

<style>

.main-content{
  margin-left:220px;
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

.form-group input,
.form-group textarea,
.form-group select{
    width:100%;
    padding:12px;
    border:1px solid #cbd5e1;
    border-radius:10px;
    box-sizing:border-box;
}

.form-group textarea{
    height:120px;
    resize:none;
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

.error{
    color:#dc2626;
    font-size:14px;
    margin-top:5px;
}

</style>

<div class="main-content">

    <div class="form-card">

        <h2>➕ Add New Category</h2>

        <form action="{{ route('categories.store') }}" method="POST">

            @csrf

            <div class="form-group">

                <label>Category Name</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter Category Name"
                    required>

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label>Description</label>

                <textarea name="description" placeholder="Enter Description">{{ old('description') }}</textarea>

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="status">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>

            </div>

            <button type="submit" class="btn-save">
                Save Category
            </button>

            <a href="{{ route('categories.index') }}" class="btn-back">
                Back
            </a>

        </form>

    </div>

</div>

</x-app-layout>