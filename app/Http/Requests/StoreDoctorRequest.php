<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDoctorRequest extends FormRequest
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
        $isCreate = $this->isMethod('post');
        $doctor = $this->route('doctor');

        return [
            'doctor_name' => ['required', 'string', 'max:150'],
            'specialization' => ['required', 'string', 'max:100'],
            'license_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('doctors', 'license_number')->ignore($doctor?->doctor_id, 'doctor_id'),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'username' => [
                Rule::when($isCreate, ['required'], ['sometimes', 'required']),
                'alpha_dash',
                'max:100',
                Rule::unique('users', 'username')->ignore($doctor?->user_id, 'user_id'),
            ],
            'password' => [
                Rule::when($isCreate, ['required'], ['nullable']),
                'string',
                'min:6',
            ],
            'status' => ['required', Rule::in([User::STATUS_AKTIF, User::STATUS_NONAKTIF])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'doctor_name.required' => 'Nama dokter wajib diisi.',
            'specialization.required' => 'Spesialisasi wajib diisi.',
            'license_number.required' => 'Nomor STR wajib diisi.',
            'license_number.unique' => 'Nomor STR sudah terdaftar.',
            'username.required' => 'Username akun dokter wajib diisi.',
            'username.unique' => 'Username sudah dipakai.',
            'password.required' => 'Password akun dokter wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ];
    }
}
