{{-- <table class="table table-striped table-bordered">
        <tr style="text-align: center">
            <th>#</th>
            <th>Attributes</th>
            <th>Value</th>
        </tr>
        @foreach ($itemInfo->itemAttributes as $key=>$item)
        <input type="hidden" name="attribute_id[]" value="{{ $item->id }}">
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $item->attribute }}</td>
                <td>
                    <input type="{{ $item->type }}" name="attribute_value[]" class="form-control custom-input" value="">
                </td>
            </tr>
        @endforeach
</table> --}}

<table class="table table-bordered table-striped">
    <thead>
        <tr class="text-center">
            <th>#</th>
            <th>Attribute</th>
            <th>Value</th>
        </tr>
    </thead>
    <tbody>
        @foreach($itemInfo->itemAttributes as $key => $attr)
            <input type="hidden" name="attribute_id[]" value="{{ $attr->id }}">
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $attr->attribute }}</td>
                <td>
                    <input
                        type="{{ $attr->type }}"
                        name="attribute_value[]"
                        class="form-control custom-input"
                        value="{{ $attr->productAttribute->attribute_value ?? '' }}">
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

