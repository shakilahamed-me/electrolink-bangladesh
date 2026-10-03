@foreach($categories as $key=>$category)
<li>
    <a href="javascript:void(0)">{{$category->name}}</a>
</li>
@endforeach