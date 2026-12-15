<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class WithdrawRequest extends FormRequest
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
        $balance = Auth::user()->wallet?->balance ?? 0;
        return [
            "withdraw_amount" => ["required", "numeric", "min:10", "decimal:0,2", "max:". $balance]
        ];
    }

    public function messages(): array{
        $balance = Auth::user()->wallet?->balance ?? 0;
        return [
            "withdraw_amount.required" => "Укажите сумму для вывода.",
            "withdraw_amount.numeric" => "Сумма должна быть числом.",
            "withdraw_amount.min" => "Минимальная сумма вывода 10 ₽.",
            "withdraw_amount.decimal" => "Сумма должна содержать не более двух знаков после запятой.",
            "withdraw_amount.max" => "Максимальная   сумма вывода {$balance} ₽.",
        ];
    }
}
