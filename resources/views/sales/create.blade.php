@import './pages/sales/create.css';
<x-app-layout>

<div class="sale-create-page">

    {{-- Page Header --}}
    <section class="sale-create-header">

        <div>
            <h2>
                <i class="bi bi-cart-plus"></i>
                Create New Sale
            </h2>

            <p>
                Create a customer-linked invoice and add pharmaceutical products.
            </p>
        </div>

        <a
            href="{{ route('sales.index') }}"
            class="sale-create-back"
        >
            <i class="bi bi-arrow-left"></i>
            Back to Sales
        </a>

    </section>

    {{-- Validation Error Summary --}}
    @if($errors->any())
        <div class="sale-create-errors">

            <strong>
                <i class="bi bi-exclamation-circle"></i>
                Please correct the following errors:
            </strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    <form
        id="saleCreateForm"
        action="{{ route('sales.store') }}"
        method="POST"
    >
        @csrf

        {{-- Invoice Information --}}
        <section class="sale-create-card">

            <h3 class="sale-create-section-title">
                <i class="bi bi-file-earmark-text"></i>
                Invoice Information
            </h3>

            <div class="sale-create-grid">

                {{-- Invoice Number --}}
                <div class="sale-create-form-group">

                    <label for="invoice_no">
                        Invoice Number
                    </label>

                    <input
                        id="invoice_no"
                        type="text"
                        name="invoice_no"
                        value="{{ old('invoice_no', $invoice) }}"
                        class="sale-create-control"
                        readonly
                    >

                </div>

                {{-- Sale Date --}}
                <div class="sale-create-form-group">

                    <label for="sale_date">
                        Sale Date
                        <span class="sale-create-required">*</span>
                    </label>

                    <input
                        id="sale_date"
                        type="date"
                        name="sale_date"
                        value="{{ old('sale_date', date('Y-m-d')) }}"
                        class="sale-create-control @error('sale_date') sale-create-control-error @enderror"
                        required
                    >

                    @error('sale_date')
                        <span class="sale-create-field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- Customer --}}
                <div class="sale-create-form-group">

                    <label for="customer_id">
                        Customer
                        <span class="sale-create-required">*</span>
                    </label>

                    <select
                        id="customer_id"
                        name="customer_id"
                        class="sale-create-control @error('customer_id') sale-create-control-error @enderror"
                        required
                    >
                        <option value="">
                            Select Customer
                        </option>

                        @foreach($customers as $customer)
                            <option
                                value="{{ $customer->id }}"
                                @selected(
                                    old('customer_id') == $customer->id
                                )
                            >
                                {{ $customer->customer_name }}
                                — {{ $customer->customer_code }}

                                @if($customer->customerType)
                                    — {{ $customer->customerType->name ?? $customer->customerType->type_name ?? '' }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @error('customer_id')
                        <span class="sale-create-field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- Medical Representative --}}
                <div class="sale-create-form-group">

                    <label for="medical_representative_id">
                        Medical Representative
                        <span class="sale-create-required">*</span>
                    </label>

                    <select
                        id="medical_representative_id"
                        name="medical_representative_id"
                        class="sale-create-control @error('medical_representative_id') sale-create-control-error @enderror"
                        required
                    >
                        <option value="">
                            Select Medical Representative
                        </option>

                        @foreach($mrs as $mr)
                            <option
                                value="{{ $mr->id }}"
                                @selected(
                                    old('medical_representative_id')
                                    == $mr->id
                                )
                            >
                                {{ $mr->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('medical_representative_id')
                        <span class="sale-create-field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- Territory --}}
                <div class="sale-create-form-group">

                    <label for="territory_id">
                        Territory
                        <span class="sale-create-required">*</span>
                    </label>

                    <select
                        id="territory_id"
                        name="territory_id"
                        class="sale-create-control @error('territory_id') sale-create-control-error @enderror"
                        required
                    >
                        <option value="">
                            Select Territory
                        </option>

                        @foreach($territories as $territory)
                            <option
                                value="{{ $territory->id }}"
                                @selected(
                                    old('territory_id') == $territory->id
                                )
                            >
                                {{ $territory->territory_name }}
                            </option>
                        @endforeach
                    </select>

                    @error('territory_id')
                        <span class="sale-create-field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

            </div>

        </section>

        {{-- Sale Items --}}
        <section class="sale-create-card sale-items-card">

            <div class="sale-items-header">

                <h3 class="sale-create-section-title">
                    <i class="bi bi-bag-plus"></i>
                    Sale Items
                </h3>

                <p>
                    Select products, verify available stock and enter the sales quantity.
                </p>

            </div>

            <div class="sale-items-table-wrapper">

                <table
                    class="sale-items-table"
                    id="salesTable"
                >
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Strength</th>
                            <th>Stock</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="saleBody">

                        <tr>

                            {{-- Product --}}
                            <td>
                                <select
                                    name="product_id[]"
                                    class="sale-item-control sale-product-select product"
                                    required
                                >
                                    <option value="">
                                        Select Product
                                    </option>

                                    @foreach($products as $product)
                                        @php
                                            $inventoryStock =
                                                optional(
                                                    $product->inventory
                                                        ->first()
                                                )->current_stock ?? 0;
                                        @endphp

                                        <option
                                            value="{{ $product->id }}"
                                            data-price="{{ $product->unit_price }}"
                                            data-stock="{{ $inventoryStock }}"
                                            data-strength="{{ $product->strength }}"
                                        >
                                            {{ $product->product_name }}

                                            @if($product->strength)
                                                — {{ $product->strength }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </td>

                            {{-- Strength --}}
                            <td>
                                <input
                                    type="text"
                                    class="sale-item-control strength"
                                    readonly
                                >
                            </td>

                            {{-- Stock --}}
                            <td>
                                <input
                                    type="number"
                                    class="sale-item-control stock"
                                    readonly
                                >
                            </td>

                            {{-- Unit Price --}}
                            <td>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="unit_price[]"
                                    class="sale-item-control price"
                                    required
                                >
                            </td>

                            {{-- Quantity --}}
                            <td>
                                <input
                                    type="number"
                                    min="1"
                                    name="quantity[]"
                                    value="1"
                                    class="sale-item-control qty"
                                    required
                                >
                            </td>

                            {{-- Row Total --}}
                            <td>
                                <input
                                    type="number"
                                    step="0.01"
                                    name="total[]"
                                    class="sale-item-control total"
                                    readonly
                                >
                            </td>

                            {{-- Add Row --}}
                            <td>
                                <button
                                    type="button"
                                    class="sale-row-action sale-add-row"
                                >
                                    <i class="bi bi-plus-lg"></i>
                                    Add
                                </button>
                            </td>

                        </tr>

                    </tbody>
                </table>

            </div>

        </section>

        
       {{-- Payment and Invoice Summary --}}
<section class="sale-create-card sale-summary-card">

    <div class="sale-summary-note">
        <h4>
            <i class="bi bi-wallet2"></i>
            Payment Information
        </h4>

        <p>
            Enter the received amount. Due amount and payment
            status will be calculated automatically.
        </p>

        <div class="sale-payment-rule-list">
            <span>
                <i class="bi bi-circle-fill"></i>
                No payment means Pending
            </span>

            <span>
                <i class="bi bi-circle-fill"></i>
                Partial payment means Partial
            </span>

            <span>
                <i class="bi bi-circle-fill"></i>
                Full payment means Paid
            </span>
        </div>
    </div>

    <div class="sale-summary-fields">

        {{-- Subtotal --}}
        <div class="sale-create-form-group">
            <label for="subtotal">
                Subtotal
            </label>

            <input
                id="subtotal"
                type="number"
                step="0.01"
                name="subtotal"
                value="{{ old('subtotal', 0) }}"
                class="sale-create-control sale-total-control"
                readonly
            >
        </div>

        {{-- Discount --}}
        <div class="sale-create-form-group">
            <label for="discount">
                Discount
            </label>

            <input
                id="discount"
                type="number"
                step="0.01"
                min="0"
                name="discount"
                value="{{ old('discount', 0) }}"
                class="sale-create-control @error('discount') sale-create-control-error @enderror"
            >

            @error('discount')
                <span class="sale-create-field-error">
                    {{ $message }}
                </span>
            @enderror
        </div>

        {{-- Grand Total --}}
        <div class="sale-create-form-group">
            <label for="grand_total">
                Grand Total
            </label>

            <input
                id="grand_total"
                type="number"
                step="0.01"
                name="grand_total"
                value="{{ old('grand_total', 0) }}"
                class="sale-create-control sale-total-control sale-grand-total"
                readonly
            >
        </div>

        {{-- Paid Amount --}}
        <div class="sale-create-form-group">
            <label for="paid_amount">
                Paid Amount
            </label>

            <input
                id="paid_amount"
                type="number"
                step="0.01"
                min="0"
                name="paid_amount"
                value="{{ old('paid_amount', 0) }}"
                class="sale-create-control @error('paid_amount') sale-create-control-error @enderror"
                placeholder="0.00"
            >

            @error('paid_amount')
                <span class="sale-create-field-error">
                    {{ $message }}
                </span>
            @enderror
        </div>

        {{-- Due Amount --}}
        <div class="sale-create-form-group">
            <label for="due_amount">
                Due Amount
            </label>

            <input
                id="due_amount"
                type="number"
                step="0.01"
                value="0.00"
                class="sale-create-control sale-due-amount"
                readonly
            >
        </div>

        {{-- Payment Status --}}
        <div class="sale-create-form-group">
            <label for="payment_status_preview">
                Payment Status
            </label>

            <input
                id="payment_status_preview"
                type="text"
                value="Pending"
                class="sale-create-control sale-payment-status-preview status-pending"
                readonly
            >
        </div>

        {{-- Payment Method --}}
        <div class="sale-create-form-group">
            <label for="payment_method">
                Payment Method
            </label>

            <select
                id="payment_method"
                name="payment_method"
                class="sale-create-control @error('payment_method') sale-create-control-error @enderror"
            >
                <option value="">
                    Select Payment Method
                </option>

                @foreach([
                    'Cash',
                    'Card',
                    'Bank Transfer',
                    'Mobile Banking',
                    'Cheque',
                    'Other'
                ] as $method)

                    <option
                        value="{{ $method }}"
                        @selected(
                            old('payment_method') === $method
                        )
                    >
                        {{ $method }}
                    </option>

                @endforeach
            </select>

            @error('payment_method')
                <span class="sale-create-field-error">
                    {{ $message }}
                </span>
            @enderror
        </div>

        {{-- Due Date --}}
        <div class="sale-create-form-group">
            <label for="due_date">
                Due Date
            </label>

            <input
                id="due_date"
                type="date"
                name="due_date"
                value="{{ old('due_date') }}"
                min="{{ date('Y-m-d') }}"
                class="sale-create-control @error('due_date') sale-create-control-error @enderror"
            >

            @error('due_date')
                <span class="sale-create-field-error">
                    {{ $message }}
                </span>
            @enderror
        </div>

    </div>

        {{-- Form Actions --}}
        <div class="sale-create-actions">

            <a
                href="{{ route('sales.index') }}"
                class="sale-cancel-button"
            >
                <i class="bi bi-x-circle"></i>
                Cancel
            </a>

            <button
                type="submit"
                class="sale-save-button"
                id="saleSaveButton"
            >
                <i class="bi bi-check2-circle"></i>
                Save Sale
            </button>

        </div>

    </form>

</section>



<script>
    document.addEventListener('DOMContentLoaded', function () {
        const saleBody = document.getElementById('saleBody');
        const discountInput = document.getElementById('discount');
        const subtotalInput = document.getElementById('subtotal');
        const grandTotalInput = document.getElementById('grand_total');
        const paidAmountInput = document.getElementById(
    'paid_amount'
);

const dueAmountInput = document.getElementById(
    'due_amount'
);

const paymentMethodInput = document.getElementById(
    'payment_method'
);

const dueDateInput = document.getElementById(
    'due_date'
);

const paymentStatusPreview = document.getElementById(
    'payment_status_preview'
);
        const saleForm = document.getElementById('saleCreateForm');
        const saveButton = document.getElementById('saleSaveButton');

        function calculateTotals() {
            let subtotal = 0;

            saleBody.querySelectorAll('tr').forEach(function (row) {
                const quantityInput = row.querySelector('.qty');
                const priceInput = row.querySelector('.price');
                const stockInput = row.querySelector('.stock');
                const totalInput = row.querySelector('.total');

                let quantity =
                    parseFloat(quantityInput.value) || 0;

                const price =
                    parseFloat(priceInput.value) || 0;

                const stock =
                    parseFloat(stockInput.value) || 0;

                if (stock > 0 && quantity > stock) {
                    alert(
                        'Selected quantity exceeds available stock.'
                    );

                    quantity = stock;
                    quantityInput.value = stock;
                }

                if (quantity < 1) {
                    quantity = 1;
                    quantityInput.value = 1;
                }

                const rowTotal = quantity * price;

                totalInput.value = rowTotal.toFixed(2);
                subtotal += rowTotal;
            });

            subtotalInput.value = subtotal.toFixed(2);

            let discount =
                parseFloat(discountInput.value) || 0;

            if (discount < 0) {
                discount = 0;
                discountInput.value = 0;
            }

            if (discount > subtotal) {
                discount = subtotal;
                discountInput.value =
                    subtotal.toFixed(2);
            }

           const grandTotal = subtotal - discount;

grandTotalInput.value = grandTotal.toFixed(2);

let paidAmount =
    parseFloat(paidAmountInput.value) || 0;

if (paidAmount < 0) {
    paidAmount = 0;
    paidAmountInput.value = '0.00';
}

if (paidAmount > grandTotal) {
    paidAmount = grandTotal;
    paidAmountInput.value =
        grandTotal.toFixed(2);
}

const dueAmount = Math.max(
    0,
    grandTotal - paidAmount
);

dueAmountInput.value = dueAmount.toFixed(2);

/*
|--------------------------------------------------------------------------
| Automatic Payment Status
|--------------------------------------------------------------------------
*/

paymentStatusPreview.classList.remove(
    'status-paid',
    'status-partial',
    'status-pending'
);

if (grandTotal > 0 && dueAmount <= 0) {
    paymentStatusPreview.value = 'Paid';

    paymentStatusPreview.classList.add(
        'status-paid'
    );

} else if (paidAmount > 0 && dueAmount > 0) {
    paymentStatusPreview.value = 'Partial';

    paymentStatusPreview.classList.add(
        'status-partial'
    );

} else {
    paymentStatusPreview.value = 'Pending';

    paymentStatusPreview.classList.add(
        'status-pending'
    );
}

/*
|--------------------------------------------------------------------------
| Payment Method and Due Date
|--------------------------------------------------------------------------
*/

if (paidAmount > 0) {
    paymentMethodInput.disabled = false;
} else {
    paymentMethodInput.value = '';
    paymentMethodInput.disabled = true;
}

if (dueAmount > 0) {
    dueDateInput.disabled = false;
} else {
    dueDateInput.value = '';
    dueDateInput.disabled = true;
}
        }

        function clearProductRow(row) {
            row.querySelector('.price').value = '';
            row.querySelector('.stock').value = '';
            row.querySelector('.strength').value = '';
            row.querySelector('.total').value = '';
            row.querySelector('.qty').value = 1;

            row.querySelector('.qty')
                .removeAttribute('max');
        }

        document.addEventListener(
            'change',
            function (event) {
                if (
                    !event.target.classList.contains(
                        'product'
                    )
                ) {
                    return;
                }

                const select = event.target;
                const row = select.closest('tr');

                const option =
                    select.options[
                        select.selectedIndex
                    ];

                if (!select.value) {
                    clearProductRow(row);
                    calculateTotals();
                    return;
                }

                const stock =
                    parseFloat(
                        option.dataset.stock
                    ) || 0;

                if (stock <= 0) {
                    alert(
                        'This product is currently out of stock.'
                    );

                    select.selectedIndex = 0;
                    clearProductRow(row);
                    calculateTotals();
                    return;
                }

                const selectedProductIds =
                    Array.from(
                        document.querySelectorAll(
                            '.product'
                        )
                    )
                    .map(function (productSelect) {
                        return productSelect.value;
                    })
                    .filter(Boolean);

                const duplicateCount =
                    selectedProductIds.filter(
                        function (productId) {
                            return (
                                productId
                                === select.value
                            );
                        }
                    ).length;

                if (duplicateCount > 1) {
                    alert(
                        'This product has already been added.'
                    );

                    select.selectedIndex = 0;
                    clearProductRow(row);
                    calculateTotals();
                    return;
                }

                row.querySelector('.price').value =
                    option.dataset.price || '';

                row.querySelector('.stock').value =
                    option.dataset.stock || '';

                row.querySelector('.strength').value =
                    option.dataset.strength || '';

                row.querySelector('.qty')
                    .setAttribute(
                        'max',
                        option.dataset.stock || 0
                    );

                calculateTotals();
            }
        );

        document.addEventListener(
            'input',
            function (event) {
                if (
    event.target.classList.contains('qty')
    || event.target.classList.contains('price')
    || event.target.id === 'discount'
    || event.target.id === 'paid_amount'
) {
    calculateTotals();
}
            }
        );

        document.addEventListener(
            'click',
            function (event) {
                const addButton =
                    event.target.closest(
                        '.sale-add-row'
                    );

                if (addButton) {
                    const firstRow =
                        saleBody.querySelector('tr');

                    const newRow =
                        firstRow.cloneNode(true);

                    newRow.querySelector(
                        '.product'
                    ).selectedIndex = 0;

                    clearProductRow(newRow);

                    const actionButton =
                        newRow.querySelector(
                            '.sale-row-action'
                        );

                    actionButton.classList.remove(
                        'sale-add-row'
                    );

                    actionButton.classList.add(
                        'sale-remove-row'
                    );

                    actionButton.innerHTML =
                        '<i class="bi bi-trash"></i> Remove';

                    saleBody.appendChild(newRow);
                    return;
                }

                const removeButton =
                    event.target.closest(
                        '.sale-remove-row'
                    );

                if (removeButton) {
                    if (
                        saleBody.querySelectorAll('tr')
                            .length === 1
                    ) {
                        alert(
                            'At least one product is required.'
                        );

                        return;
                    }

                    removeButton.closest('tr').remove();
                    calculateTotals();
                }
            }
        );

      saleForm.addEventListener(
    'submit',
    function (event) {
        const grandTotal =
            parseFloat(grandTotalInput.value) || 0;

        const paidAmount =
            parseFloat(paidAmountInput.value) || 0;

        const dueAmount =
            parseFloat(dueAmountInput.value) || 0;

        if (grandTotal <= 0) {
            event.preventDefault();

            alert(
                'Please select at least one valid product.'
            );

            return;
        }

        if (
            paidAmount > 0
            && !paymentMethodInput.value
        ) {
            event.preventDefault();

            alert(
                'Please select a payment method.'
            );

            paymentMethodInput.focus();

            return;
        }

        if (
            dueAmount > 0
            && !dueDateInput.value
        ) {
            event.preventDefault();

            alert(
                'Please select a due date.'
            );

            dueDateInput.focus();

            return;
        }

        saveButton.disabled = true;

        saveButton.innerHTML =
            '<i class="bi bi-hourglass-split"></i> Saving...';
    }
);
    });
</script>

</x-app-layout>