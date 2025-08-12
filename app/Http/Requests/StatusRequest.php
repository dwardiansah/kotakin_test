<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// app/Http/Requests/StatusRequest.php
class StatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('role');
        return [
            'name' => [
                'required',
                Rule::unique('roles', 'name')->ignore($id),
            ],
        ];
    }
}
