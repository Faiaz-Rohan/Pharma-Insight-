<div class="per-page-wrapper">

    <label class="per_page">

        Per Page

    </label>

    <select
        name="per_page"
        onchange="this.form.submit()">

        @foreach([10,15,20] as $size)

            <option
                value="{{ $size }}"
                {{ request('per_page',10)==$size ? 'selected' : '' }}>

                {{ $size }}

            </option>

        @endforeach

    </select>

</div>