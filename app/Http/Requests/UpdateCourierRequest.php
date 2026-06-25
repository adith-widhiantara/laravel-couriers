<?php

namespace App\Http\Requests;

use Adithwidhiantara\Crud\Contracts\UpdateRequestContract;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCourierRequest extends FormRequest implements UpdateRequestContract
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $courierId = $this->route('courier');

        return [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:20', 'unique:couriers,phone,'.$courierId],
            'email' => ['required', 'email', 'max:255', 'unique:couriers,email,'.$courierId],
            'level' => ['required', 'integer', 'between:1,5'],
            'status' => ['sometimes', 'string', 'in:active,inactive'],
        ];
    }
}
