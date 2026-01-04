<?php

namespace App\Http\Requests;

use Backpack\CRUD\app\Http\Requests\CrudRequest;

class ProductRequest extends CrudRequest
{
    /**
     * Authorization
     */
    public function authorize()
    {
        return backpack_auth()->check();
    }

    /**
     * Validation rules
     */
    public function rules()
    {
        return [
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer|min:0',
            'material'    => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
