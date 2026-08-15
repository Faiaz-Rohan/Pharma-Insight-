<x-app-layout>

    {{-- Product Edit Page --}}
    <div class="product-form-page">

    <div class="product-form-card">

        {{-- Page Header --}}
        <div class="product-form-header">
            <div>
                <h1>Edit Product</h1>
                <p>
                    Update product information and online pharmacy image.
                </p>
            </div>

            <a
                href="{{ route('products.index') }}"
                class="product-form-back"
            >
                Back to Products
            </a>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="product-form-alert product-form-alert-error">
                <ul class="product-form-error-list">
                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Product Update Form --}}
        <form
            action="{{ route('products.update', $product->id) }}"
            method="POST"
            enctype="multipart/form-data"
            id="productEditForm"
        >
            @csrf
            @method('PUT')

            {{-- Product Information --}}
            <div class="product-form-grid">

                <div class="product-form-field">
                    <label for="category_id">
                        Category
                    </label>

                    <select
                        name="category_id"
                        id="category_id"
                        class="product-form-control"
                        required
                    >
                        <option value="">
                            Select Category
                        </option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old(
                                    'category_id',
                                    $product->category_id
                                ) == $category->id
                                    ? 'selected'
                                    : ''
                                }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div class="product-form-field">
                    <label for="product_code">
                        Product Code
                    </label>

                    <input
                        type="text"
                        name="product_code"
                        id="product_code"
                        class="product-form-control"
                        value="{{ old(
                            'product_code',
                            $product->product_code
                        ) }}"
                        required
                    >
                </div>


                <div class="product-form-field">
                    <label for="product_name">
                        Product Name
                    </label>

                    <input
                        type="text"
                        name="product_name"
                        id="product_name"
                        class="product-form-control"
                        value="{{ old(
                            'product_name',
                            $product->product_name
                        ) }}"
                        required
                    >
                </div>


                <div class="product-form-field">
                    <label for="generic_name">
                        Generic Name
                    </label>

                    <input
                        type="text"
                        name="generic_name"
                        id="generic_name"
                        class="product-form-control"
                        value="{{ old(
                            'generic_name',
                            $product->generic_name
                        ) }}"
                    >
                </div>


                <div class="product-form-field">
                    <label for="manufacturer">
                        Manufacturer
                    </label>

                    <input
                        type="text"
                        name="manufacturer"
                        id="manufacturer"
                        class="product-form-control"
                        value="{{ old(
                            'manufacturer',
                            $product->manufacturer
                        ) }}"
                    >
                </div>


                <div class="product-form-field">
                    <label for="dosage_form">
                        Dosage Form
                    </label>

                    <select
                        name="dosage_form"
                        id="dosage_form"
                        class="product-form-control"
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
                                {{ old(
                                    'dosage_form',
                                    $product->dosage_form
                                ) == $dosageForm
                                    ? 'selected'
                                    : ''
                                }}
                            >
                                {{ $dosageForm }}
                            </option>

                        @endforeach
                    </select>
                </div>


                <div class="product-form-field">
                    <label for="strength">
                        Strength
                    </label>

                    <input
                        type="text"
                        name="strength"
                        id="strength"
                        class="product-form-control"
                        value="{{ old(
                            'strength',
                            $product->strength
                        ) }}"
                        placeholder="e.g. 500 mg"
                    >
                </div>


                <div class="product-form-field">
                    <label for="pack_size">
                        Pack Size
                    </label>

                    <input
                        type="text"
                        name="pack_size"
                        id="pack_size"
                        class="product-form-control"
                        value="{{ old(
                            'pack_size',
                            $product->pack_size
                        ) }}"
                        placeholder="e.g. 10 x 10 Tablets"
                    >
                </div>


                <div class="product-form-field">
                    <label for="unit_price">
                        Unit Price (৳)
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        name="unit_price"
                        id="unit_price"
                        class="product-form-control"
                        value="{{ old(
                            'unit_price',
                            $product->unit_price
                        ) }}"
                        required
                    >
                </div>


                <div class="product-form-field">
                    <label for="reorder_level">
                        Reorder Level
                    </label>

                    <input
                        type="number"
                        min="0"
                        name="reorder_level"
                        id="reorder_level"
                        class="product-form-control"
                        value="{{ old(
                            'reorder_level',
                            $product->reorder_level
                        ) }}"
                        required
                    >
                </div>


                <div class="product-form-field">
                    <label for="status">
                        Status
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="product-form-control"
                    >
                        <option
                            value="1"
                            {{ (int) old(
                                'status',
                                $product->status
                            ) === 1
                                ? 'selected'
                                : ''
                            }}
                        >
                            Active
                        </option>

                        <option
                            value="0"
                            {{ (int) old(
                                'status',
                                $product->status
                            ) === 0
                                ? 'selected'
                                : ''
                            }}
                        >
                            Inactive
                        </option>
                    </select>
                </div>


                <div class="product-form-field product-form-field--full">
                    <label for="description">
                        Description
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        class="product-form-control"
                        placeholder="Enter product description..."
                    >{{ old(
                        'description',
                        $product->description
                    ) }}</textarea>
                </div>

{{-- ============================================================
    Product Main Image
============================================================ --}}

<section
    class="product-image-section"
    x-data="{
        previewUrl: null,
        fileName: '',

        previewImage(event) {
            const file = event.target.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp',
                'image/avif'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert(
                    'Please select a JPG, PNG, WEBP or AVIF image.'
                );

                event.target.value = '';
                return;
            }

            const maxSize =
                5 * 1024 * 1024;

            if (file.size > maxSize) {
                alert(
                    'Image size must be maximum 5 MB.'
                );

                event.target.value = '';
                return;
            }

            if (this.previewUrl) {
                URL.revokeObjectURL(
                    this.previewUrl
                );
            }

            this.previewUrl =
                URL.createObjectURL(file);

            this.fileName =
                file.name;
        },

        resetSelectedImage() {
            if (this.previewUrl) {
                URL.revokeObjectURL(
                    this.previewUrl
                );
            }

            this.previewUrl = null;
            this.fileName = '';

            if (this.$refs.imageInput) {
                this.$refs.imageInput.value = '';
            }
        }
    }"
>

    {{-- Section Title --}}
    <div class="product-image-section-header">
        <h3>
            Product Main Image
        </h3>
    </div>


    <div class="product-image-layout">

        {{-- ====================================================
            Current + New Image Preview
        ==================================================== --}}
        <div class="product-current-image-card">

            {{-- Current Image --}}
            <div class="product-image-preview-group">

                <h4>
                    Current Image
                </h4>

                <div class="product-image-preview-box">

                    @if ($product->image_path)

                        <img
                            src="{{ asset(
                                'storage/' .
                                ltrim(
                                    $product->image_path,
                                    '/'
                                )
                            ) }}"
                            alt="{{ $product->product_name }}"
                            class="product-image-preview"
                        >

                    @else

                        <div class="product-image-placeholder">

                            <i class="bi bi-image"></i>

                            <span>
                                No product image
                            </span>

                        </div>

                    @endif

                </div>

            </div>


            {{-- New Selected Image --}}
            <div class="product-image-preview-group">

                <h4>
                    New Selected Image
                </h4>

                <div class="product-image-preview-box">

                    {{-- Selected Preview --}}
                    <template x-if="previewUrl">

                        <img
                            :src="previewUrl"
                            alt="New selected image"
                            class="product-image-preview"
                        >

                    </template>


                    {{-- Empty Preview --}}
                    <div
                        x-show="!previewUrl"
                        class="product-image-placeholder"
                    >
                        <i class="bi bi-image"></i>

                        <span>
                            No new image selected
                        </span>
                    </div>

                </div>


                {{-- Selected File Name --}}
                <div
                    x-cloak
                    x-show="previewUrl"
                    class="product-selected-file"
                >
                    <i class="bi bi-check-circle-fill"></i>

                    <span x-text="fileName"></span>
                </div>


                {{-- Cancel New Selection --}}
                <button
                    x-cloak
                    x-show="previewUrl"
                    type="button"
                    class="product-image-reset"
                    @click="resetSelectedImage()"
                >
                    <i class="bi bi-x-lg"></i>

                    Remove Selected Image
                </button>

            </div>

        </div>


        {{-- ====================================================
            Replace Image Upload
        ==================================================== --}}
        <label class="product-image-upload">

            <input
                x-ref="imageInput"
                type="file"
                name="image"
                accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif"
                @change="previewImage($event)"
            >

            <div class="product-image-upload-content">

                <i class="bi bi-cloud-arrow-up"></i>

                <strong>
                    Replace Product Image
                </strong>

                <span>
                    Click here to select image
                </span>

                <small>
                    JPG, PNG, WEBP or AVIF • Maximum 5 MB
                </small>

            </div>

        </label>

    </div>
{{-- ============================================================
    Form Actions
============================================================ --}}

<div class="product-form-actions">

    <a
        href="{{ route('products.index') }}"
        class="product-back-button"
    >
        <i class="bi bi-arrow-left"></i>
        Back
    </a>

    <button
        type="submit"
        class="product-submit-button"
    >
        <i class="bi bi-check-lg"></i>
        Update Product
    </button>

</div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const imageInput =
        document.getElementById('productImageInput');

    const imagePreview =
        document.getElementById('productImagePreview');

    const imagePlaceholder =
        document.getElementById('productImagePlaceholder');

    if (!imageInput || !imagePreview) {
        return;
    }

    imageInput.addEventListener('change', function (event) {

        const file =
            event.target.files[0];

        if (!file) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Image Type
        |--------------------------------------------------------------------------
        */

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/avif'
        ];

        if (!allowedTypes.includes(file.type)) {

            alert(
                'Please select a JPG, PNG, WEBP or AVIF image.'
            );

            imageInput.value = '';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Validate Image Size
        |--------------------------------------------------------------------------
        */

        const maxSize =
            5 * 1024 * 1024;

        if (file.size > maxSize) {

            alert(
                'Image size must be less than 5 MB.'
            );

            imageInput.value = '';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Generate Image Preview
        |--------------------------------------------------------------------------
        */

        const reader =
            new FileReader();

        reader.onload = function (e) {

            imagePreview.src =
                e.target.result;

            imagePreview.style.display =
                'block';

            if (imagePlaceholder) {
                imagePlaceholder.style.display =
                    'none';
            }
        };

        reader.readAsDataURL(file);
    });

});
</script>

    </div>

</x-app-layout>