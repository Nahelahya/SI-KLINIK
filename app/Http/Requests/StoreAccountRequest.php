<?php

namespace App\Http\Requests;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAccountRequest extends FormRequest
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

        return [
            'role_id' => ['required', 'integer', Rule::exists('roles', 'role_id')->whereNot('role_name', Role::DOKTER)],
            'name' => ['required', 'string', 'max:150'],
            'username' => [
                'required',
                'alpha_dash',
                'max:100',
                Rule::unique('users', 'username')->ignore($this->route('user')?->user_id, 'user_id'),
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
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Akun dokter harus dibuat melalui menu Data Dokter.',
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah dipakai.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ];
    }
}
