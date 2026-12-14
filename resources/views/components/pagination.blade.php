<div class="row admin-pagination-bar mx-0 align-items-center">
    <div class="col-md-4 px-0">
        <p class="mb-0 text-muted" style="font-size: 13px;">Displaying {{ getDataFrom($datas) }} to {{ getDataTo($datas) }} of {{ $datas->total() }} items</p>
    </div>
    <div class="col-md-8 px-0 d-flex flex-row-reverse">
        {!! $datas->links('pagination::bootstrap-4') !!}
    </div>
</div>
