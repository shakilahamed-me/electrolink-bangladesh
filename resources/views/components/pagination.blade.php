<div class="row p-1">
    <div class="col-md-4">
        <p> Displaying {{ getDataFrom($datas) }} to {{ getDataTo($datas) }} of {{ $datas->total() }} items</p>
    </div>
    <div class="col-md-8 d-flex flex-row-reverse">
        {!! $datas->links('pagination::bootstrap-4') !!}
    </div>
</div>
