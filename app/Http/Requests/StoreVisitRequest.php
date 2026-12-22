<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitRequest extends FormRequest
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
            'doctor_id' => ['required', 'integer', 'exists:doctors,doctor_id'],
            'service_id' => ['required', 'integer', 'exists:services,service_id'],
            'visit_date' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'doctor_id.required' => 'Dokter wajib dipilih.',
            'service_id.required' => 'Layanan wajib dipilih.',
            'visit_date.required' => 'Tanggal kunjungan wajib diisi.',
            'visit_date.before_or_equal' => 'Tanggal kunjungan tidak boleh di masa depan.',
        ];
    }
}
