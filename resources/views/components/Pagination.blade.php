<div class="pagination-wrapper">

    <div class="pagination-info">

        Showing

        {{ $data->firstItem() ?? 0 }}

        to

        {{ $data->lastItem() ?? 0 }}

        of

        {{ $data->total() }}

        entries

    </div>

    <div class="pagination-links">

        {{ $data->links() }}

    </div>

</div>

<style>

.pagination-wrapper{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-top:20px;

    flex-wrap:wrap;

    gap:15px;

}

.pagination-info{

    color:#64748b;

    font-size:14px;

}

.pagination-links nav{

    margin:0;

}

</style>