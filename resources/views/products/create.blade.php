<x-app-layout>

    <div class="product-create-page">

        {{-- Page Header --}}
        <header class="product-create-header">
            <div class="product-create-header__copy">
                <span class="product-create-eyebrow">
                    Product Management
                </span>

                <h1>Add New Product</h1>

                <p>
                    Create a new PharmaInsight product and upload the
                    main image that will be used by the Online Pharmacy.
                </p>
            </div>

            <a
                href="{{ route('products.index') }}"
                class="product-create-back"
            >
                <i class="bi bi-arrow-left"></i>
                Back to Products
            </a>
        </header>


        {{-- Validation Errors --}}
        @if ($errors->any())
            <div
                class="product-create-alert product-create-alert--error"
                role="alert"
            >
                <div class="product-create-alert__title">
                    <i class="bi bi-exclamation-circle"></i>
                    Please check the following fields
                </div>

                <ul class="product-create-error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- Product Create Card --}}
        <section class="product-create-card">

            <form
                action="{{ route('products.store') }}"
                method="POST"
                enctype="multipart/form-data"
                id="productCreateForm"
            >
                @csrf


                {{-- Product Information --}}
                <section class="product-create-section">

                    <div class="product-create-section__header">
                        <div>
                            <span class="product-create-section__icon">
                                <i class="bi bi-box-seam"></i>
                            </span>

                            <div>
                                <h2>Product Information</h2>
                                <p>
                                    Enter the basic catalogue information
                                    for this product.
                                </p>
                            </div>
                        </div>
                    </div>


                    <div class="product-create-grid">

                        <div class="product-create-field">
                            <label for="category_id">
                                Category
                                <span>*</span>
                            </label>

                            <select
                                name="category_id"
                                id="category_id"
                                class="product-create-control"
                                required
                            >
                                <option value="">
                                    Select Category
                                </option>

                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected(
                                            old('category_id')
                                            == $category->id
                                        )
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('category_id')
                                <small class="product-create-field-error">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>


                        <div class="product-create-field">
                            <label for="product_code">
                                Product Code
                                <span>*</span>
                            </label>

                            <input
                                type="text"
                                name="product_code"
                                id="product_code"
                                class="product-create-control"
                                value="{{ old('product_code') }}"
                                placeholder="e.g. PRD-0468"
                                autocomplete="off"
                                required
                            >

                            @error('product_code')
                                <small class="product-create-field-error">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>


                        <div class="product-create-field">
                            <label for="product_name">
                                Product Name
                                <span>*</span>
                            </label>

                            <input
                                type="text"
                                name="product_name"
                                id="product_name"
                                class="product-create-control"
                                value="{{ old('product_name') }}"
                                placeholder="Enter product name"
                                required
                            >

                            @error('product_name')
                                <small class="product-create-field-error">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>


                        <div class="product-create-field">
                            <label for="generic_name">
                                Generic Name
                            </label>

                            <input
                                type="text"
                                name="generic_name"
                                id="generic_name"
                                class="product-create-control"
                                value="{{ old('generic_name') }}"
                                placeholder="Enter generic name"
                            >
                        </div>


                        <div class="product-create-field">
                            <label for="manufacturer">
                                Manufacturer
                            </label>

                            <input
                                type="text"
                                name="manufacturer"
                                id="manufacturer"
                                class="product-create-control"
                                value="{{ old('manufacturer') }}"
                                placeholder="Enter manufacturer"
                            >
                        </div>


                        <div class="product-create-field">
                            <label for="dosage_form">
                                Dosage Form
                            </label>

                            <select
                                name="dosage_form"
                                id="dosage_form"
                                class="product-create-control"
                            >
                                <option value="">
                                    Select Dosage Form
                                </option>

                                @foreach ([
                                    'Tablet',
                                    'Capsule',
                                    'Syrup',
                                    'Injection',
                                    'Suspension',
                                    'Cream',
                                    'Ointment',
                                    'Drops'
                                ] as $dosageForm)
                                    <option
                                        value="{{ $dosageForm }}"
                                        @selected(
                                            old('dosage_form')
                                            === $dosageForm
                                        )
                                    >
                                        {{ $dosageForm }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        <div class="product-create-field">
                            <label for="strength">
                                Strength
                            </label>

                            <input
                                type="text"
                                name="strength"
                                id="strength"
                                class="product-create-control"
                                value="{{ old('strength') }}"
                                placeholder="e.g. 500 mg"
                            >
                        </div>


                        <div class="product-create-field">
                            <label for="pack_size">
                                Pack Size
                            </label>

                            <input
                                type="text"
                                name="pack_size"
                                id="pack_size"
                                class="product-create-control"
                                value="{{ old('pack_size') }}"
                                placeholder="e.g. 10 x 10 Tablets"
                            >
                        </div>


                        <div class="product-create-field">
                            <label for="unit_price">
                                Unit Price (৳)
                                <span>*</span>
                            </label>

                            <input
                                type="number"
                                name="unit_price"
                                id="unit_price"
                                class="product-create-control"
                                value="{{ old('unit_price') }}"
                                min="0"
                                step="0.01"
                                placeholder="0.00"
                                required
                            >

                            @error('unit_price')
                                <small class="product-create-field-error">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>


                        <div class="product-create-field">
                            <label for="reorder_level">
                                Reorder Level
                                <span>*</span>
                            </label>

                            <input
                                type="number"
                                name="reorder_level"
                                id="reorder_level"
                                class="product-create-control"
                                value="{{ old('reorder_level', 10) }}"
                                min="0"
                                step="1"
                                required
                            >

                            @error('reorder_level')
                                <small class="product-create-field-error">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>


                        <div class="product-create-field">
                            <label for="status">
                                Status
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="product-create-control"
                            >
                                <option
                                    value="1"
                                    @selected(
                                        (int) old('status', 1) === 1
                                    )
                                >
                                    Active
                                </option>

                                <option
                                    value="0"
                                    @selected(
                                        (int) old('status', 1) === 0
                                    )
                                >
                                    Inactive
                                </option>
                            </select>
                        </div>


                        <div
                            class="
                                product-create-field
                                product-create-field--full
                            "
                        >
                            <label for="description">
                                Description
                            </label>

                            <textarea
                                name="description"
                                id="description"
                                class="product-create-control"
                                rows="5"
                                placeholder="Enter product description..."
                            >{{ old('description') }}</textarea>
                        </div>

                    </div>
                </section>


                {{-- Product Main Image --}}
                <section class="product-create-section">

                    <div class="product-create-section__header">
                        <div>
                            <span class="product-create-section__icon">
                                <i class="bi bi-image"></i>
                            </span>

                            <div>
                                <h2>Product Main Image</h2>
                                <p>
                                    Upload one main image for the product.
                                    It will be saved with the product and
                                    can be used by the Online Pharmacy API.
                                </p>
                            </div>
                        </div>
                    </div>


                    <div class="product-create-image-grid">

                        {{-- Image Preview --}}
                        <div class="product-create-preview">
                            <span class="product-create-preview__label">
                                Image Preview
                            </span>

                            <div class="product-create-preview__frame">
                                <img
                                    src=""
                                    alt="Selected product image preview"
                                    id="productImagePreview"
                                    hidden
                                >

                                <div
                                    class="product-create-preview__empty"
                                    id="productImageEmpty"
                                >
                                    <i class="bi bi-image"></i>

                                    <strong>No image selected</strong>

                                    <small>
                                        Your selected image will appear here.
                                    </small>
                                </div>
                            </div>
                        </div>


                        {{-- Image Upload --}}
                        <div class="product-create-upload">
                            <input
                                type="file"
                                name="image"
                                id="productImage"
                                accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif"
                            >

                            <label for="productImage">
                                <span class="product-create-upload__icon">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                </span>

                                <strong>
                                    Choose Product Image
                                </strong>

                                <span
                                    class="product-create-upload__filename"
                                    id="productImageFileName"
                                >
                                    Click to select an image
                                </span>

                                <small>
                                    JPG, JPEG, PNG, WEBP or AVIF
                                    • Maximum 5 MB
                                </small>
                            </label>

                            @error('image')
                                <small class="product-create-field-error">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                    </div>
                </section>
{{-- Product Image Preview --}}
<div class="product-current-image-card">

    <h4>
        Selected Image Preview
    </h4>

    <div class="product-image-preview-box">

        <img
            id="productImagePreview"
            src=""
            alt="Product image preview"
            class="product-image-preview"
            style="display: none;"
        >

        <div
            id="productImagePlaceholder"
            class="product-image-placeholder"
        >
            <i class="bi bi-image"></i>

            <span>
                Select an image to preview
            </span>
        </div>

    </div>

</div>

                {{-- Form Actions --}}
                <footer class="product-create-actions">
                    <a
                        href="{{ route('products.index') }}"
                        class="product-create-button product-create-button--secondary"
                    >
                        <i class="bi bi-arrow-left"></i>
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="product-create-button product-create-button--primary"
                        id="productCreateSubmit"
                    >
                        <i class="bi bi-plus-circle"></i>
                        Save Product
                    </button>
                </footer>

            </form>
        </section>
    </div>


    {{-- Image Preview Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const imageInput =
                document.getElementById('productImage');

            const imagePreview =
                document.getElementById('productImagePreview');

            const imageEmpty =
                document.getElementById('productImageEmpty');

            const fileName =
                document.getElementById('productImageFileName');

            if (!imageInput) {
                return;
            }

            imageInput.addEventListener('change', function () {
                const file =
                    this.files && this.files.length
                        ? this.files[0]
                        : null;

                if (!file) {
                    if (fileName) {
                        fileName.textContent =
                            'Click to select an image';
                    }

                    if (imagePreview) {
                        imagePreview.src = '';
                        imagePreview.hidden = true;
                    }

                    if (imageEmpty) {
                        imageEmpty.hidden = false;
                    }

                    return;
                }

                if (fileName) {
                    fileName.textContent = file.name;
                }

                const objectUrl =
                    URL.createObjectURL(file);

                if (imagePreview) {
                    imagePreview.src = objectUrl;
                    imagePreview.hidden = false;

                    imagePreview.onload = function () {
                        URL.revokeObjectURL(objectUrl);
                    };
                }

                if (imageEmpty) {
                    imageEmpty.hidden = true;
                }
            });
        });
    </script>

</x-app-layout>
