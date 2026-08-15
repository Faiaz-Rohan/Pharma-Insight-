<x-app-layout>
@include('layouts.sidebar')

<style>
.main-content {
   
    padding: 30px;
    background: #f8fafc;
    min-height: 100vh;
}

.card {
    max-width: 700px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.card h2 {
    margin-bottom: 10px;
    color: #0f172a;
}

.card p {
    color: #64748b;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #334155;
}

.form-control {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    box-sizing: border-box;
}

.button-group {
    display: flex;
    gap: 10px;
    margin-top: 25px;
}

.btn-update {
    background: #16a34a;
    color: #fff;
    border: none;
    padding: 12px 25px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
}

.btn-back {
    background: #64748b;
    color: #fff;
    text-decoration: none;
    padding: 12px 25px;
    border-radius: 10px;
    font-weight: 600;
}

.error {
    color: #dc2626;
    margin-top: 5px;
    font-size: 14px;
}
</style>

<div class="main-content">
    <div class="card">
        <h2>✏ Edit Category</h2>
        <p>Update category information</p>

        @if ($errors->any())
            <div style="margin-bottom:20px;background:#fee2e2;color:#b91c1c;padding:12px 15px;border-radius:10px;font-weight:600;">
                <ul style="margin:0;padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.update', $category->id) }}" method="POST" onsubmit="return confirm('Save these changes?')">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" {{ old('status', $category->status) == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status', $category->status) == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-update">Update Category</button>
                <a href="{{ route('categories.index') }}" class="btn-back">Back</a>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
