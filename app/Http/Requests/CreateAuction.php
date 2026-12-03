<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAuction extends FormRequest{
    public function rules(): array{
        return [
            "title"=> ["required", "string", "max:100"],
            "description"=> ["required", "string", "max:100"],
            "starting_price"=> ["required", "string", "max:100"],
            "image"=> ["required", "image", "mimes:png,jpg,jpeg,gif,webp", "max:2048"],
            "min_bid_steps"=> ["required", "string", "max:100"],
            "ends_at"=> ["required", "string", "max:100"],
        ];
    }

    public function messages(): array{
        return [
            'title.required' => 'Введите название лота.',
            'title.string' => 'Название лота должно быть строкой.',
            'title.max' => 'Название лота не должно превышать 100 символов.',

            // Описание
            'description.required' => 'Введите описание лота.',
            'description.string' => 'Описание должно быть строкой.',
            'description.max' => 'Описание не должно превышать 100 символов.',

            // Начальная цена
            'starting_price.required' => 'Укажите начальную цену.',
            'starting_price.string' => 'Начальная цена должна быть строкой.',
            'starting_price.max' => 'Начальная цена не должна превышать 100 символов.',

            // Изображение
            'image.required' => 'Добавьте изображение лота.',
            'image.string' => 'Изображение имеет неверный формат.',
            'image.max' => 'Размер изображения слишком большой.',

            // Шаг ставки
            'min_bid_steps.required' => 'Укажите минимальный шаг ставки.',
            'min_bid_steps.string' => 'Шаг ставки должен быть строкой.',
            'min_bid_steps.max' => 'Шаг ставки не должен превышать 100 символов.',

            // Дата окончания
            'ends_at.required' => 'Укажите дату и время окончания аукциона.',
            'ends_at.string' => 'Дата окончания имеет неверный формат.',
            'ends_at.max' => 'Значение даты окончания слишком длинное.',
        ];
    }
}