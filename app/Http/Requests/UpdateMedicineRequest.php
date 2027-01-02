<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateMedicineRequest extends StoreMedicineRequest
{
    /**
     * The rules for a new medicine, except that its own slug and SKU may stay the same.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $unique = fn ($column) => Rule::unique('medicines', $column)->ignore($this->route('medicine'));

        return [
            'slug' => ['nullable', 'string', 'max:255', $unique('slug')],
            'sku' => ['required', 'string', 'max:255', $unique('sku')],
        ] + parent::rules();
    }
}
