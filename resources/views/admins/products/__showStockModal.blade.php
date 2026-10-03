<!-- Modal -->
<div class="modal-dialog ">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="exampleModalLabel">Product Stock</h3>
        </div>
        <form action="{{ route('admin.stock.store') }}" method="post" id="ajax_form">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product_id }}">
            <div class="modal-body">
                <div class="row">
                    <div class="form-group col-md-12 col-sm-6">
                        <strong>Product Purchase Rate</strong>
                        <input type="number" class="form-control custom-input" name="purchase_rate" id="purchase_rate"
                            required placeholder="Product Purchase Rate" />
                        @if ($errors->has('purchase_rate'))
                            <span class="error">{{ $errors->first('purchase_rate') }}</span>
                        @endif
                    </div>
                    <div class="form-group col-md-12 col-sm-6">
                        <strong>Product Sell Rate</strong>
                        <input type="number" class="form-control custom-input" name="sell_rate" id="sell_rate"
                            required placeholder="Product Sell Rate" />
                        @if ($errors->has('sell_rate'))
                            <span class="error">{{ $errors->first('sell_rate') }}</span>
                        @endif
                    </div>
                    <div class="form-group col-md-12 col-sm-6">
                        <strong>Product Quantity</strong>
                        <input type="number" class="form-control custom-input" name="quantity" id="quantity" required
                            placeholder="Product Quantity" />
                        @if ($errors->has('quantity'))
                            <span class="error">{{ $errors->first('quantity') }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" id="modal_close">Close</button>
                <button type="submit" class="btn btn-primary"  id="save-btn" type="submit">Save changes</button>
            </div>
        </form>
    </div>
</div>


