<?php

namespace App\Providers;

use Illuminate\Support\Facades\Lang;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerTranslations();
    }

    private function registerTranslations(): void
    {
        Lang::addLines([
            'validation.required' => 'Поле «:attribute» обязательно для заполнения.',
            'validation.email' => 'Поле «:attribute» должно быть корректным email-адресом.',
            'validation.unique' => 'Такое значение поля «:attribute» уже занято.',
            'validation.confirmed' => 'Подтверждение поля «:attribute» не совпадает.',
            'validation.integer' => 'Поле «:attribute» должно быть числом.',
            'validation.numeric' => 'Поле «:attribute» должно быть числом.',
            'validation.string' => 'Поле «:attribute» должно быть строкой.',
            'validation.between.numeric' => 'Поле «:attribute» должно быть от :min до :max.',
            'validation.min.string' => 'Поле «:attribute» должно содержать не менее :min символов.',
            'validation.min.numeric' => 'Поле «:attribute» должно быть не меньше :min.',
            'validation.max.string' => 'Поле «:attribute» не должно превышать :max символов.',
            'validation.max.numeric' => 'Поле «:attribute» не должно превышать :max.',
            'validation.attributes.username' => 'имя пользователя',
            'validation.attributes.email' => 'email',
            'validation.attributes.password' => 'пароль',
            'validation.attributes.title' => 'название',
            'validation.attributes.description' => 'описание',
            'validation.attributes.location_name' => 'место',
            'validation.attributes.latitude' => 'широта',
            'validation.attributes.longitude' => 'долгота',
            'validation.attributes.cost_rub' => 'стоимость',
            'validation.attributes.rating_transport' => 'удобство передвижения',
            'validation.attributes.rating_safety' => 'безопасность',
            'validation.attributes.rating_population' => 'населённость',
            'validation.attributes.rating_vegetation' => 'растительность',
            'auth.failed' => 'Неверный email или пароль.',
            'auth.password' => 'Неверный пароль.',
            'auth.throttle' => 'Слишком много попыток входа. Повторите через :seconds секунд.',
        ], 'ru');
    }
}
