<?php

namespace App\Http\Requests;

use App\Models\Transaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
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
            'payment_method' => ['required', Rule::in([Transaction::TUNAI, Transaction::TRANSFER, Transaction::QRIS])],
            'amount_paid' => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'amount_paid.required' => 'Jumlah bayar wajib diisi.',
            'amount_paid.numeric' => 'Jumlah bayar harus berupa angka.',
        ];
    }
}
