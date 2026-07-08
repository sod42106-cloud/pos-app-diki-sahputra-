<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // ignore unique check untuk record yang sedang diedit
        $id = $this->route('category')?->id;

        return [
            'name' => ['required', 'string', 'max:100', "unique:categories,name,{$id}"],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max'      => 'Nama kategori maksimal 100 karakter.',
            'name.unique'   => 'Nama kategori sudah ada.',
        ];
    }
}
