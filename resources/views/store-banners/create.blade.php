<x-app-layout>

    
<div class="banner-admin-page">

    <div class="banner-page-header">

        <div>
            <span class="banner-page-kicker">
                ONLINE STORE
            </span>

            <h1>Add New Banner</h1>

            <p>
                Upload a promotional banner for
                the public pharmacy website.
            </p>
        </div>

        <a
            href="{{ route('store-banners.index') }}"
            class="banner-secondary-btn"
        >
            <i class="bi bi-arrow-left"></i>
            Back
        </a>

    </div>


    @if ($errors->any())

        <div class="banner-alert-error">

            <strong>
                Please fix the following:
            </strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>

        </div>

    @endif


    <form
        action="{{ route('store-banners.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="banner-form-card"
    >

        @csrf


        <div class="banner-form-section">

            <div class="banner-form-heading">
                <span class="banner-form-icon">
                    <i class="bi bi-image"></i>
                </span>

                <div>
                    <h2>Banner Image</h2>

                    <p>
                        Upload the promotional image
                        displayed on the storefront.
                    </p>
                </div>
            </div>


            <div class="banner-upload-area">

                <input
                    type="file"
                    name="image"
                    id="bannerImageInput"
                    accept="
                        .jpg,
                        .jpeg,
                        .png,
                        .webp,
                        .avif
                    "
                    required
                >

                <label for="bannerImageInput">

                    <i class="bi bi-cloud-arrow-up"></i>

                    <strong>
                        Choose banner image
                    </strong>

                    <span>
                        JPG, PNG, WEBP or AVIF
                    </span>

                    <small>
                        Recommended:
                        wide ecommerce banner
                    </small>

                </label>

            </div>

        </div>


        <div class="banner-form-section">

            <div class="banner-form-heading">

                <span class="banner-form-icon">
                    <i class="bi bi-card-text"></i>
                </span>

                <div>
                    <h2>Banner Information</h2>

                    <p>
                        Configure the banner title,
                        link and display order.
                    </p>
                </div>

            </div>


            <div class="banner-form-grid">

                <div class="banner-field banner-field-full">

                    <label for="title">
                        Banner Title
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title') }}"
                        placeholder="Example: Mega Healthcare Sale"
                        required
                    >

                </div>


                <div class="banner-field banner-field-full">

                    <label for="link_url">
                        Banner Link
                    </label>

                    <input
                        type="text"
                        name="link_url"
                        id="link_url"
                        value="{{ old('link_url') }}"
                        placeholder="/products"
                    >

                    <small>
                        Example:
                        /products,
                        /categories/baby-care
                    </small>

                </div>


                <div class="banner-field">

                    <label for="sort_order">
                        Display Order
                    </label>

                    <input
                        type="number"
                        name="sort_order"
                        id="sort_order"
                        value="{{ old(
                            'sort_order',
                            0
                        ) }}"
                        min="0"
                    >

                    <small>
                        Smaller number appears first.
                    </small>

                </div>


                <div class="banner-field">

                    <label>
                        Status
                    </label>

                    <label class="banner-toggle-field">

                        <input
                            type="hidden"
                            name="is_active"
                            value="0"
                        >

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{
                                old(
                                    'is_active',
                                    true
                                )
                                    ? 'checked'
                                    : ''
                            }}
                        >

                        <span>
                            Active
                        </span>

                    </label>

                </div>


                <div class="banner-field">

                    <label for="starts_at">
                        Start Date & Time
                    </label>

                    <input
                        type="datetime-local"
                        name="starts_at"
                        id="starts_at"
                        value="{{ old('starts_at') }}"
                    >

                    <small>
                        Leave empty to start immediately.
                    </small>

                </div>


                <div class="banner-field">

                    <label for="ends_at">
                        End Date & Time
                    </label>

                    <input
                        type="datetime-local"
                        name="ends_at"
                        id="ends_at"
                        value="{{ old('ends_at') }}"
                    >

                    <small>
                        Leave empty for no expiry.
                    </small>

                </div>

            </div>

        </div>


        <div class="banner-form-footer">

            <a
                href="{{ route('store-banners.index') }}"
                class="banner-secondary-btn"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="banner-primary-btn"
            >
                <i class="bi bi-cloud-arrow-up"></i>
                Save Banner
            </button>

        </div>

    </form>

</div>

</x-app-layout>