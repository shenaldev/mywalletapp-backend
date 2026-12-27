<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200', Rule::unique('categories')->ignore($this->route('category'))],
            'icon' => 'nullable|string|max:200',
            'primary' => 'required|boolean',
        ];
    }

    /**
     * Get the "after" validation callables for the request.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $category = $this->route('category');

                if (! $category instanceof Category || $validator->errors()->isNotEmpty()) {
                    return;
                }

                // THE SLUG IS SCOPED TO THE CATEGORY OWNER, NOT TO THE ADMIN
                if (Category::slugExistsForUser($this->string('name')->value(), $category->user_id, $category->id)) {
                    $validator->errors()->add('name', 'Category already exist');
                }
            },
        ];
    }
}
