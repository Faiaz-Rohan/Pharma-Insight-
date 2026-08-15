<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

trait HasPagination
{
    public function paginateData(
        Builder $query,
        Request $request,
        $default = 10
    ) {
        $perPage = in_array(
            (int) $request->get('per_page', $default),
            [10, 15, 20],
            true
        )
            ? (int) $request->get('per_page', $default)
            : $default;

        return $query
            ->paginate($perPage)
            ->withQueryString();
    }
}