<x-app-layout>
@include('layouts.sidebar')

<style>
.main-content {
    margin-left: 200px;
    padding: 30px;
    background: #f8fafc;
    min-height: 100vh;
}

.form-card {
    max-width: 750px;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.form-card h2 {
    margin-bottom: 25px;
    color: #0f172a;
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
    margin-top: 25px;
    display: flex;
    gap: 10px;
}

.btn-update {
    background: #2563eb;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
}

.btn-update:hover {
    background: #1d4ed8;
}

.btn-back {
    background: #64748b;
    color: white;
    text-decoration: none;
    padding: 12px 25px;
    border-radius: 10px;
    font-weight: 600;
}

.btn-back:hover {
    background: #475569;
}

.error {
    color: #dc2626;
    margin-top: 5px;
    font-size: 14px;
}
</style>

<div class="main-content">
    <div class="form-card">
        <h2>✏ Edit Inventory</h2>

        @if ($errors->any())
            <div style="margin-bottom:20px;background:#fee2e2;color:#b91c1c;padding:12px 15px;border-radius:10px;font-weight:600;">
                <ul style="margin:0;padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('inventory.update', $inventory->id) }}" method="POST" onsubmit="return confirm('Save these inventory changes?')">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Product</label>
                <select name="product_id" class="form-control" required>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id', $inventory->product_id) == $product->id ? 'selected' : '' }}>
                            {{ $product->product_name }}
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Current Stock</label>
                <input type="number" name="current_stock" class="form-control" value="{{ old('current_stock', $inventory->current_stock) }}" required>
                @error('current_stock')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Batch Number</label>
                <input type="text" name="batch_no" class="form-control" value="{{ old('batch_no', $inventory->batch_no) }}" required>
                @error('batch_no')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Expiry Date</label>
                <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date', $inventory->expiry_date) }}" required>
                @error('expiry_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="button-group">
                <button type="submit" class="btn-update">Update Inventory</button>
                <a href="{{ route('inventory.index') }}" class="btn-back">Back</a>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
