<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class InsertOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'user_id' => 'required',
            'email' => 'required|email',
            'user_address_id' => 'required',
            'shipping_price' => 'required',
            'tax' => 'required',
            'grand_total' => 'required',
            'qty' => 'required',
            'shipping_method_id' => ' required',
            'payment_method_id' => 'required',
            'cart_items' => 'required'
        ];
    }
}
