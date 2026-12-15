<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DepositRequest extends FormRequest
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
            "deposit_amount" => ["required", "numeric", "min:10", "decimal:0,2", "max:9999999999.99"],
        ];
    }

    public function messages(): array{
        return [
            "deposit_amount.required" => "Укажите сумму для пополнения.",
            "deposit_amount.numeric" => "Сумма должна быть числом.",
            "deposit_amount.min" => "Минимальная сумма пополнения 10 ₽.",
            "deposit_amount.max" => "Максимальная сумма пополнения 9 999 999 999.99 ₽.",
            "deposit_amount.decimal" => "Сумма должна содержать не более двух знаков после запятой."
        ];
    }
}
