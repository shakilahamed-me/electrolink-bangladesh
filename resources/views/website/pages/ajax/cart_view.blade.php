<tbody id="cart-body">
    @foreach ($cartInfos['items'] as $key => $cartInfo)
    <tr>
        <td>
            <div class="d-flex align-items-center">
                <img src="{{ asset($cartInfo['thumbnail'] ?? '/default.jpg') }}" alt="{{ $cartInfo['name'] }}" width="70" height="50" class="me-2 rounded">
                <div style="font-size: 12px;">
                    <a href="{{ route('dynamicUrl', ['slug' => $cartInfo['slug'] ?? 'not-found']) }}" class="text-dark">{{ $cartInfo['name'] }}</a>
                </div>
            </div>
        </td>
        <td class="text-center">
            <div class="d-flex justify-content-center align-items-center quantity">
                <button class="quantity_btn" onclick="reductQuantity({{ $cartInfo['stock_id'] }})">
                    <i class="fa fa-minus"></i>
                </button>
                <input type="text" value="{{ $cartInfo['quantity'] }}" readonly>
                <button class="quantity_btn" onclick="increaseQuantity({{ $cartInfo['stock_id'] }})">
                    <i class="fa fa-plus"></i>
                </button>
            </div>
        </td>
        <td class="text-center" style="font-size: 12px">৳ {{ $cartInfo['unit_price'] ?? 0 }}</td>
        <td class="text-center" style="font-size: 12px">৳ {{ $cartInfo['net_price'] ?? 0 }}</td>
        <td class="text-center">
            <button class="btn btn-sm btn-danger" onclick="removeProduct({{ $cartInfo['stock_id'] }})">
                <i class="fa fa-trash"></i>
            </button>
        </td>
    </tr>
    @endforeach
</tbody>

