<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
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
        return [
            'name' => ['required', 'min:3', 'max:25', Rule::unique('categories')->ignore($this?->category?->id)],
            'slug' => ['required', Rule::unique('categories')->ignore($this?->category?->id)],
            'parent_id' => ['nullable', 'exists:categories,id'],
        ];
    }

    public function validated($key = null, $default = null)
    {
        $data = parent::validated();

        if ($this->isMethod('post')) {
            $data['user_id'] = auth()->id();
        }

        return $data;
    }
}
