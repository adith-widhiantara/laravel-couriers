<?php

namespace App\Http\Requests;

use Adithwidhiantara\Crud\Contracts\StoreRequestContract;
use Illuminate\Foundation\Http\FormRequest;

class StoreCourierRequest extends FormRequest implements StoreRequestContract
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:20', 'unique:couriers,phone'],
            'email' => ['required', 'email', 'max:255', 'unique:couriers,email'],
            'level' => ['required', 'integer', 'between:1,5'],
            'status' => ['sometimes', 'string', 'in:active,inactive'],
        ];
    }
}
