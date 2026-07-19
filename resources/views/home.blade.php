@extends('layouts.app')

@section('title', config('app.name'))

@section('content')
    <div class="hero text-center py-5 px-3">
        <span class="badge text-bg-light border mb-3">Дневник путешествий</span>
        <h1 class="display-4 fw-bold mb-3">Делитесь своими путешествиями</h1>
        <p class="lead text-secondary mx-auto mb-4" style="max-width: 620px;">
            Synergy&nbsp;Travel&nbsp;— записывайте поездки с местом на карте, стоимостью и оценками,
            и смотрите путешествия других участников.
        </p>
        <div class="d-flex gap-2 justify-content-center">
            @guest
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Начать</a>
                @endif
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">Войти</a>
                @endif
            @endguest
        </div>
    </div>
@endsection
