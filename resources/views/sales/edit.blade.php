<x-app-layout>

@php
    $oldSaleDate = old(
        'sale_date',
        $sale->sale_date
            ? $sale->sale_date->format('Y-m-d')
            : ''
    );

    $oldDueDate = old(
        'due_date',
        $sale->due_date
            ? $sale->due_date->format('Y-m-d')
            : ''
    );

    $currentDue = max(
        0,
        (float) $sale->grand_total
        - (float) $sale->paid_amount
    );
@endphp

<div class="sale-edit-page">

    <div class="sale-edit-toolbar">

        <div>
            <h1>
                <i class="bi bi-pencil-square"></i>
                Edit Sale
            </h1>

            <p>
                Update invoice, customer and payment information.
            </p>
        </div>

        <div class="sale-edit-toolbar-actions">

            <a
                href="{{ route('sales.show', $sale) }}"
                class="sale-edit-view-button"
            >
                <i class="bi bi-eye"></i>
                View Invoice
            </a>

            <a
                href="{{ route('sales.index') }}"
                class="sale-edit-back-button"
            >
                <i class="bi bi-arrow-left"></i>
                Back
            </a>

        </div>

    </div>

    @if($errors->any())
        <div class="sale-edit-error-box">
            <i class="bi bi-exclamation-triangle"></i>

            <div>
                <strong>
                    Please correct the following information:
                </strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('sales.update', $sale) }}"
        id="saleEditForm"
    >
        @csrf
        @method('PUT')

        <div class="sale-edit-grid">

            {{-- Sale Information --}}
            <section class="sale-edit-card">

                <div class="sale-edit-card-header">
                    <div class="sale-edit-card-icon">
                        <i class="bi bi-receipt"></i>
                    </div>

                    <div>
                        <h2>Sale Information</h2>
                        <p>Invoice and customer information</p>
                    </div>
                </div>

                <div class="sale-edit-fields">

                    <div class="sale-edit-field">
                        <label for="invoice_no">
                            Invoice Number
                        </label>

                        <input
                            id="invoice_no"
                            type="text"
                            name="invoice_no"
                            value="{{ old('invoice_no', $sale->invoice_no) }}"
                            class="sale-edit-control"
                            required
                        >
                    </div>

                    <div class="sale-edit-field">
                        <label for="sale_date">
                            Sale Date
                        </label>

                        <input
                            id="sale_date"
                            type="date"
                            name="sale_date"
                            value="{{ $oldSaleDate }}"
                            class="sale-edit-control"
                            required
                        >
                    </div>

                    <div class="sale-edit-field sale-edit-field-full">
                        <label for="customer_id">
                            Customer
                        </label>

                        <select
                            id="customer_id"
                            name="customer_id"
                            class="sale-edit-control"
                            required
                        >
                            <option value="">
                                Select Customer
                            </option>

                            @foreach($customers as $customer)
                                <option
                                    value="{{ $customer->id }}"
                                    @selected(
                                        (string) old(
                                            'customer_id',
                                            $sale->customer_id
                                        )
                                        === (string) $customer->id
                                    )
                                >
                                    {{ $customer->customer_name }}
                                    — {{ $customer->customer_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sale-edit-field">
                        <label for="medical_representative_id">
                            Medical Representative
                        </label>

                        <select
                            id="medical_representative_id"
                            name="medical_representative_id"
                            class="sale-edit-control"
                            required
                        >
                            <option value="">
                                Select Representative
                            </option>

                            @foreach($mrs as $mr)
                                <option
                                    value="{{ $mr->id }}"
                                    @selected(
                                        (string) old(
                                            'medical_representative_id',
                                            $sale->medical_representative_id
                                        )
                                        === (string) $mr->id
                                    )
                                >
                                    {{ $mr->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sale-edit-field">
                        <label for="territory_id">
                            Territory
                        </label>

                        <select
                            id="territory_id"
                            name="territory_id"
                            class="sale-edit-control"
                            required
                        >
                            <option value="">
                                Select Territory
                            </option>

                            @foreach($territories as $territory)
                                <option
                                    value="{{ $territory->id }}"
                                    @selected(
                                        (string) old(
                                            'territory_id',
                                            $sale->territory_id
                                        )
                                        === (string) $territory->id
                                    )
                                >
                                    {{ $territory->territory_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

            </section>

            {{-- Payment Information --}}
            <section class="sale-edit-card">

                <div class="sale-edit-card-header">
                    <div class="sale-edit-card-icon payment">
                        <i class="bi bi-wallet2"></i>
                    </div>

                    <div>
                        <h2>Payment Information</h2>
                        <p>Payment and due management</p>
                    </div>
                </div>

                <div class="sale-edit-fields">

                    <div class="sale-edit-field">
                        <label for="subtotal">
                            Subtotal
                        </label>

                        <input
                            id="subtotal"
                            type="number"
                            value="{{ number_format($sale->subtotal, 2, '.', '') }}"
                            class="sale-edit-control sale-edit-readonly"
                            readonly
                        >
                    </div>

                    <div class="sale-edit-field">
                        <label for="discount">
                            Discount
                        </label>

                        <input
                            id="discount"
                            type="number"
                            step="0.01"
                            min="0"
                            name="discount"
                            value="{{ old('discount', $sale->discount) }}"
                            class="sale-edit-control"
                            required
                        >
                    </div>

                    <div class="sale-edit-field">
                        <label for="grand_total">
                            Grand Total
                        </label>

                        <input
                            id="grand_total"
                            type="number"
                            value="{{ number_format($sale->grand_total, 2, '.', '') }}"
                            class="sale-edit-control sale-edit-grand-total"
                            readonly
                        >
                    </div>

                    <div class="sale-edit-field">
                        <label for="paid_amount">
                            Paid Amount
                        </label>

                        <input
                            id="paid_amount"
                            type="number"
                            step="0.01"
                            min="0"
                            name="paid_amount"
                            value="{{ old('paid_amount', $sale->paid_amount) }}"
                            class="sale-edit-control"
                            required
                        >
                    </div>

                    <div class="sale-edit-field">
                        <label for="due_amount">
                            Due Amount
                        </label>

                        <input
                            id="due_amount"
                            type="number"
                            value="{{ number_format($currentDue, 2, '.', '') }}"
                            class="sale-edit-control sale-edit-due"
                            readonly
                        >
                    </div>

                    <div class="sale-edit-field">
                        <label for="payment_status_preview">
                            Payment Status
                        </label>

                        <input
                            id="payment_status_preview"
                            type="text"
                            value="{{ $sale->payment_status }}"
                            class="sale-edit-control sale-edit-status"
                            readonly
                        >
                    </div>

                    <div class="sale-edit-field">
                        <label for="payment_method">
                            Payment Method
                        </label>

                        <select
                            id="payment_method"
                            name="payment_method"
                            class="sale-edit-control"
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
                                'Other',
                            ] as $method)
                                <option
                                    value="{{ $method }}"
                                    @selected(
                                        old(
                                            'payment_method',
                                            $sale->payment_method
                                        ) === $method
                                    )
                                >
                                    {{ $method }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sale-edit-field">
                        <label for="due_date">
                            Due Date
                        </label>

                        <input
                            id="due_date"
                            type="date"
                            name="due_date"
                            value="{{ $oldDueDate }}"
                            class="sale-edit-control"
                        >
                    </div>

                </div>

            </section>

        </div>

        {{-- Product Items --}}
        <section class="sale-edit-card sale-edit-products-card">

            <div class="sale-edit-card-header">
                <div class="sale-edit-card-icon products">
                    <i class="bi bi-capsule"></i>
                </div>

                <div>
                    <h2>Invoice Products</h2>
                    <p>
                        Product quantities are read-only during
                        payment editing.
                    </p>
                </div>
            </div>

            <div class="sale-edit-table-wrapper">

                <table class="sale-edit-table">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Line Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sale->items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>
                                        {{ $item->product->product_name ?? 'N/A' }}
                                    </strong>
                                </td>

                                <td>{{ $item->quantity }}</td>

                                <td>
                                    ৳ {{ number_format(
                                        $item->unit_price,
                                        2
                                    ) }}
                                </td>

                                <td>
                                    ৳ {{ number_format(
                                        $item->subtotal,
                                        2
                                    ) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    No invoice products found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

        </section>

        <div class="sale-edit-actions">

            <a
                href="{{ route('sales.show', $sale) }}"
                class="sale-edit-cancel"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="sale-edit-save"
                id="saleEditSaveButton"
            >
                <i class="bi bi-check2-circle"></i>
                Update Sale
            </button>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('saleEditForm');
    const subtotalInput = document.getElementById('subtotal');
    const discountInput = document.getElementById('discount');
    const grandTotalInput = document.getElementById('grand_total');
    const paidAmountInput = document.getElementById('paid_amount');
    const dueAmountInput = document.getElementById('due_amount');
    const statusInput = document.getElementById(
        'payment_status_preview'
    );
    const paymentMethodInput = document.getElementById(
        'payment_method'
    );
    const dueDateInput = document.getElementById('due_date');
    const saveButton = document.getElementById(
        'saleEditSaveButton'
    );

    function calculatePayment() {
        const subtotal =
            parseFloat(subtotalInput.value) || 0;

        let discount =
            parseFloat(discountInput.value) || 0;

        if (discount < 0) {
            discount = 0;
        }

        if (discount > subtotal) {
            discount = subtotal;
            discountInput.value = subtotal.toFixed(2);
        }

        const grandTotal = Math.max(
            0,
            subtotal - discount
        );

        grandTotalInput.value = grandTotal.toFixed(2);

        let paidAmount =
            parseFloat(paidAmountInput.value) || 0;

        if (paidAmount < 0) {
            paidAmount = 0;
            paidAmountInput.value = '0.00';
        }

        if (paidAmount > grandTotal) {
            paidAmount = grandTotal;
            paidAmountInput.value = grandTotal.toFixed(2);
        }

        const dueAmount = Math.max(
            0,
            grandTotal - paidAmount
        );

        dueAmountInput.value = dueAmount.toFixed(2);

        statusInput.classList.remove(
            'is-paid',
            'is-partial',
            'is-pending'
        );

        if (grandTotal > 0 && dueAmount <= 0) {
            statusInput.value = 'Paid';
            statusInput.classList.add('is-paid');
        } else if (
            paidAmount > 0
            && dueAmount > 0
        ) {
            statusInput.value = 'Partial';
            statusInput.classList.add('is-partial');
        } else {
            statusInput.value = 'Pending';
            statusInput.classList.add('is-pending');
        }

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

    discountInput.addEventListener(
        'input',
        calculatePayment
    );

    paidAmountInput.addEventListener(
        'input',
        calculatePayment
    );

    form.addEventListener('submit', function (event) {
        const paidAmount =
            parseFloat(paidAmountInput.value) || 0;

        const dueAmount =
            parseFloat(dueAmountInput.value) || 0;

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
            '<i class="bi bi-hourglass-split"></i> Updating...';
    });

    calculatePayment();
});
</script>

</x-app-layout>