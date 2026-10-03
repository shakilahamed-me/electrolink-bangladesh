<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        switch ($this->method()) {
            case 'POST':
                return [
                    'order_no' => 'unique:orders,order_no|nullable|string',
                    'order_date' => 'date_format:Y-m-d H:i:s|nullable',
                    'customer_id' => 'exists:customers,id|nullable|integer',
                    'address_id' => 'exists:customer_addresses,id|nullable|integer',
                    'union_id' => 'exists:unions,id|nullable|integer',
                    'product_price' => 'numeric|min:0',
                    'product_discount' => 'numeric|min:0',
                    'invoice_discount' => 'numeric|min:0',
                    'delivery_charge' => 'numeric|min:0',
                    'commission' => 'numeric|min:0',
                    'voucher_id' => 'exists:vouchers,id|nullable|integer',
                    'is_bkash_paid' => 'boolean',
                    'is_online_paid' => 'boolean',
                    'is_cash_on' => 'boolean',
                    'is_address_printed' => 'boolean',
                    'is_invoice_printed' => 'boolean',
                    'is_delivered' => 'boolean',
                    'is_cancelled' => 'boolean',
                    'is_proccessing' => 'boolean',
                    'is_packing' => 'boolean',
                    'is_shipping' => 'boolean',
                    'voucher_code' => 'nullable|string',
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'order_no' => 'unique:orders,order_no|nullable|string',
                    'order_date' => 'date_format:Y-m-d H:i:s|nullable',
                    'customer_id' => 'exists:customers,id|nullable|integer',
                    'address_id' => 'exists:customer_addresses,id|nullable|integer',
                    'union_id' => 'exists:unions,id|nullable|integer',
                    'product_price' => 'numeric|min:0',
                    'product_discount' => 'numeric|min:0',
                    'invoice_discount' => 'numeric|min:0',
                    'delivery_charge' => 'numeric|min:0',
                    'commission' => 'numeric|min:0',
                    'voucher_id' => 'exists:vouchers,id|nullable|integer',
                    'is_bkash_paid' => 'boolean',
                    'is_online_paid' => 'boolean',
                    'is_cash_on' => 'boolean',
                    'is_address_printed' => 'boolean',
                    'is_invoice_printed' => 'boolean',
                    'is_delivered' => 'boolean',
                    'is_cancelled' => 'boolean',
                    'is_proccessing' => 'boolean',
                    'is_packing' => 'boolean',
                    'is_shipping' => 'boolean',
                    'voucher_code' => 'string',
                ];
                break;
        }
    }
}
