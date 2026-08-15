<x-app-layout>
@include('layouts.sidebar')

<style>
.main-content {
    margin-left: ;
    padding: 30px;
    background: #f8fafc;
    min-height: 100vh;
}

.card {
    max-width: 800px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.card h2 {
    margin-bottom: 25px;
    color: #0f172a;
}

.form-group {
    margin-bottom: 20px;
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

.btn-save {
    background: #2563eb;
    color: #fff;
    padding: 12px 25px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
}

.btn-back {
    background: #64748b;
    color: #fff;
    padding: 12px 25px;
    border-radius: 10px;
    text-decoration: none;
    margin-right: 10px;
}

.error {
    color: #dc2626;
    margin-top: 5px;
    font-size: 14px;
}

.alert-success {
    background: #dcfce7;
    color: #166534;
    padding: 12px 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-weight: 600;
}
</style>

<div class="main-content">
    <div class="card">
        <h2>📦 Add Inventory</h2>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('inventory.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Product</label>
                <select name="product_id" class="form-control" required>
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                    @endforeach
                </select>
                @error('product_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Current Stock</label>
                <input type="number" name="current_stock" class="form-control" value="0" required>
                @error('current_stock')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Batch Number</label>
                <input type="text" name="batch_no" class="form-control" placeholder="e.g. BT2026001" required>
                @error('batch_no')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Expiry Date</label>
                <input type="date" name="expiry_date" class="form-control" required>
                @error('expiry_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top:25px;">
                <a href="{{ route('inventory.index') }}" class="btn-back">← Back</a>
                <button type="submit" class="btn-save">💾 Save Inventory</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>