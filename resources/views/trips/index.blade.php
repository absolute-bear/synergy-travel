@extends('layouts.app')

@section('title', $heading.' — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <h1 class="h3 fw-bold mb-0">{{ $heading }}</h1>
        @auth
            @if (Route::has('trips.create'))
                <a href="{{ route('trips.create') }}" class="btn btn-primary btn-sm">Добавить путешествие</a>
            @endif
        @endauth
    </div>

    <form method="GET" action="{{ $mine ? route('trips.mine') : route('trips.index') }}" class="row g-2 align-items-end mb-4">
        @unless ($mine)
            <div class="col-6 col-md-3">
                <label for="author" class="form-label small text-secondary mb-1">Автор</label>
                <select id="author" name="author" class="form-select form-select-sm">
                    <option value="">Все авторы</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}" @selected($authorId === $author->id)>{{ $author->username }}</option>
                    @endforeach
                </select>
            </div>
        @endunless
        <div class="col-6 col-md-3">
            <label for="sort" class="form-label small text-secondary mb-1">Сортировать</label>
            <select id="sort" name="sort" class="form-select form-select-sm">
                <option value="created_at" @selected($sortBy === 'created_at')>По дате</option>
                <option value="title" @selected($sortBy === 'title')>По названию</option>
                <option value="cost_rub" @selected($sortBy === 'cost_rub')>По стоимости</option>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label for="order" class="form-label small text-secondary mb-1">Порядок</label>
            <select id="order" name="order" class="form-select form-select-sm">
                <option value="desc" @selected($order === 'desc')>По убыванию</option>
                <option value="asc" @selected($order === 'asc')>По возрастанию</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <button type="submit" class="btn btn-primary btn-sm w-100">Показать</button>
        </div>
    </form>

    @if ($trips->isEmpty())
        <div class="text-center text-secondary py-5">
            @if ($mine)
                <p class="mb-3">Вы ещё не добавили ни одного путешествия.</p>
                @if (Route::has('trips.create'))
                    <a href="{{ route('trips.create') }}" class="btn btn-outline-primary">Добавить первое</a>
                @endif
            @else
                <p class="mb-0">Путешествий пока нет.</p>
            @endif
        </div>
    @else
        <div class="row g-4">
            @foreach ($trips as $trip)
                <div class="col-12 col-md-6 col-lg-4">
                    @include('partials.trip-card', ['trip' => $trip])
                </div>
            @endforeach
        </div>
    @endif
@endsection
