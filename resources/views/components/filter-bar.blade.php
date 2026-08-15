@props([
    'action',
    'resetUrl' => null,
    'filters' => [],
    'title' => 'Filters',
    'applyLabel' => 'Apply',
])

<section
    {{ $attributes->class([
        'app-filter-bar'
    ]) }}
>
    <form
        method="GET"
        action="{{ $action }}"
        class="app-filter-bar__form"
    >

        {{-- Component Title --}}
        <div class="app-filter-bar__title">
            <i class="bi bi-funnel"></i>

            <span>{{ $title }}</span>
        </div>

        {{-- Dynamic Filter Fields --}}
        @foreach($filters as $filter)

            @php
                $type = $filter['type'] ?? 'text';
                $name = $filter['name'] ?? '';
                $label = $filter['label'] ?? '';
                $value = $filter['value'] ?? '';
                $id = $filter['id'] ?? $name;
                $placeholder = $filter['placeholder'] ?? '';
                $icon = $filter['icon'] ?? null;
                $options = $filter['options'] ?? [];
                $fieldClass = $filter['class'] ?? '';
            @endphp

            <div class="app-filter-field {{ $fieldClass }}">

                <label for="{{ $id }}">
                    {{ $label }}
                </label>

                @if($type === 'select')

                    <select
                        id="{{ $id }}"
                        name="{{ $name }}"
                        class="app-filter-control"
                    >
                        @foreach($options as $optionValue => $optionLabel)

                            <option
                                value="{{ $optionValue }}"
                                @selected(
                                    (string) $value
                                    === (string) $optionValue
                                )
                            >
                                {{ $optionLabel }}
                            </option>

                        @endforeach
                    </select>

                @else

                    <div class="app-filter-control-wrapper">

                        @if($icon)
                            <i class="bi {{ $icon }}"></i>
                        @endif

                        <input
                            id="{{ $id }}"
                            type="{{ $type }}"
                            name="{{ $name }}"
                            value="{{ $value }}"
                            placeholder="{{ $placeholder }}"
                            class="app-filter-control {{ $icon ? 'has-icon' : '' }}"

                            @if(isset($filter['min']))
                                min="{{ $filter['min'] }}"
                            @endif

                            @if(isset($filter['max']))
                                max="{{ $filter['max'] }}"
                            @endif

                            @if(isset($filter['step']))
                                step="{{ $filter['step'] }}"
                            @endif
                        >

                    </div>

                @endif

            </div>

        @endforeach

        {{-- Actions --}}
        <div class="app-filter-bar__actions">

            <button
                type="submit"
                class="app-filter-apply"
            >
                <i class="bi bi-search"></i>
                {{ $applyLabel }}
            </button>

            @if($resetUrl)

                <a
                    href="{{ $resetUrl }}"
                    class="app-filter-reset"
                    title="Reset filters"
                >
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>

            @endif

        </div>

    </form>
</section>