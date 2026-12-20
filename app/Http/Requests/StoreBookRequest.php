<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'isbn'        => ['nullable', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($this->route('book'))],
            'description' => 'nullable|string|max:2000',
            'year'        => 'nullable|integer|min:1000',
            'category_id' => 'nullable|exists:categories,id',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
