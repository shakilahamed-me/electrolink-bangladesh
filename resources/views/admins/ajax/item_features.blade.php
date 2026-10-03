<table class="table ">

@foreach($itemInfo->json_fields??[] as $key=>$field)
    <tr>
        <td><strong>{{$field->feature}}</strong></td>
    <td>
            <input type="{{$field->feature_type}}" class="form-control custom-input" placeholder="feature value" name="{{$field->feature}}" required>
        </td>
    </tr>
@endforeach
</table>
