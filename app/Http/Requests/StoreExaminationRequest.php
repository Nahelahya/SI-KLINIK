<?php

namespace App\Http\Requests;

use App\Models\Medicine;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreExaminationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'complaint' => ['required', 'string', 'max:2000'],
            'diagnosis' => ['required', 'string', 'max:2000'],
            'examination_result' => ['nullable', 'string', 'max:2000'],
            'treatment' => ['nullable', 'string', 'max:2000'],
            'items' => ['nullable', 'array'],
            'items.*.medicine_id' => ['required', 'integer', 'exists:medicines,medicine_id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.dosage' => ['required', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'complaint.required' => 'Keluhan wajib diisi.',
            'diagnosis.required' => 'Diagnosis wajib diisi.',
            'items.*.medicine_id.required' => 'Obat wajib dipilih.',
            'items.*.quantity.required' => 'Jumlah wajib diisi.',
            'items.*.quantity.min' => 'Jumlah minimal 1.',
            'items.*.dosage.required' => 'Aturan pakai wajib diisi.',
        ];
    }

    /**
     * @return array<int, \Closure>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['items', 'items.*.medicine_id', 'items.*.quantity'])) {
                    return;
                }

                $totals = [];
                foreach ($this->input('items', []) as $item) {
                    $medicineId = (int) ($item['medicine_id'] ?? 0);
                    $totals[$medicineId] = ($totals[$medicineId] ?? 0) + (int) ($item['quantity'] ?? 0);
                }

                foreach ($totals as $medicineId => $quantity) {
                    $medicine = Medicine::find($medicineId);

                    if ($medicine !== null && $quantity > $medicine->stock) {
                        $validator->errors()->add(
                            'items',
                            'Stok '.$medicine->medicine_name.' tidak mencukupi. Tersisa '.$medicine->stock.' '.$medicine->unit.'.'
                        );
                    }
                }
            },
        ];
    }
}
