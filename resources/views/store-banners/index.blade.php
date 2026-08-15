<x-app-layout>



<div class="banner-admin-page">

    <div class="banner-page-header">
        <div>
            <span class="banner-page-kicker">
                ONLINE STORE
            </span>

            <h1>Banner Management</h1>

            <p>
                Manage promotional banners displayed
                on the public pharmacy website.
            </p>
        </div>

        <a
            href="{{ route('store-banners.create') }}"
            class="banner-primary-btn"
        >
            <i class="bi bi-plus-lg"></i>
            Add Banner
        </a>
    </div>


    @if (session('success'))
        <div class="banner-alert-success">
            <i class="bi bi-check-circle"></i>

            <span>
                {{ session('success') }}
            </span>
        </div>
    @endif


    <div class="banner-card">

        <div class="banner-card-header">
            <div>
                <h2>Promotional Banners</h2>

                <p>
                    {{ $banners->count() }}
                    banner(s) found
                </p>
            </div>
        </div>


        <div class="banner-table-wrapper">

            <table class="banner-table">

                <thead>
                    <tr>
                        <th>Preview</th>
                        <th>Banner</th>
                        <th>Destination</th>
                        <th>Order</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <th class="banner-action-column">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($banners as $banner)

                        <tr>

                            <td>
                                <div class="banner-preview">

                                    <img
                                        src="{{ asset(
                                            'storage/'
                                            . $banner->image_path
                                        ) }}"
                                        alt="{{ $banner->title }}"
                                    >

                                </div>
                            </td>


                            <td>
                                <div class="banner-info">

                                    <strong>
                                        {{ $banner->title }}
                                    </strong>

                                    <small>
                                        ID #{{ $banner->id }}
                                    </small>

                                </div>
                            </td>


                            <td>

                                @if ($banner->link_url)

                                    <span class="banner-link-text">
                                        <i class="bi bi-link-45deg"></i>

                                        {{ $banner->link_url }}
                                    </span>

                                @else

                                    <span class="banner-muted">
                                        No link
                                    </span>

                                @endif

                            </td>


                            <td>
                                <span class="banner-order-badge">
                                    {{ $banner->sort_order }}
                                </span>
                            </td>


                            <td>

                                <div class="banner-schedule">

                                    @if ($banner->starts_at)

                                        <small>
                                            From:
                                            {{
                                                $banner->starts_at
                                                    ->format(
                                                        'd M Y, h:i A'
                                                    )
                                            }}
                                        </small>

                                    @else

                                        <small>
                                            Start: Anytime
                                        </small>

                                    @endif


                                    @if ($banner->ends_at)

                                        <small>
                                            Until:
                                            {{
                                                $banner->ends_at
                                                    ->format(
                                                        'd M Y, h:i A'
                                                    )
                                            }}
                                        </small>

                                    @else

                                        <small>
                                            End: No limit
                                        </small>

                                    @endif

                                </div>

                            </td>


                            <td>

                                @if ($banner->is_active)

                                    <span
                                        class="
                                            banner-status
                                            banner-status-active
                                        "
                                    >
                                        <i
                                            class="
                                                bi
                                                bi-check-circle-fill
                                            "
                                        ></i>

                                        Active
                                    </span>

                                @else

                                    <span
                                        class="
                                            banner-status
                                            banner-status-inactive
                                        "
                                    >
                                        <i
                                            class="
                                                bi
                                                bi-pause-circle-fill
                                            "
                                        ></i>

                                        Inactive
                                    </span>

                                @endif

                            </td>


                            <td>

                                <div class="banner-actions">

                                    <a
                                        href="{{ route(
                                            'store-banners.edit',
                                            $banner
                                        ) }}"
                                        class="banner-edit-btn"
                                        title="Edit Banner"
                                    >
                                        <i
                                            class="
                                                bi
                                                bi-pencil-square
                                            "
                                        ></i>
                                    </a>


                                    <form
                                        action="{{ route(
                                            'store-banners.destroy',
                                            $banner
                                        ) }}"
                                        method="POST"
                                        onsubmit="
                                            return confirm(
                                                'Delete this banner?'
                                            );
                                        "
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="banner-delete-btn"
                                            title="Delete Banner"
                                        >
                                            <i
                                                class="
                                                    bi
                                                    bi-trash3
                                                "
                                            ></i>
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="7"
                                class="banner-empty-cell"
                            >

                                <div class="banner-empty">

                                    <i
                                        class="
                                            bi
                                            bi-images
                                        "
                                    ></i>

                                    <strong>
                                        No banners added yet
                                    </strong>

                                    <p>
                                        Add your first promotional
                                        banner for the pharmacy store.
                                    </p>

                                    <a
                                        href="{{
                                            route(
                                                'store-banners.create'
                                            )
                                        }}"
                                    >
                                        Add Banner
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-app-layout>