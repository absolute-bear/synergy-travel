@extends('layouts.app')

@section('title', $trip->title.' — '.config('app.name'))

@section('content')
    <a href="{{ route('trips.index') }}" class="text-secondary small text-decoration-none">← К ленте</a>

    <div class="row justify-content-center mt-1">
        <div class="col-lg-9">
            @include('partials.trip-cover', ['trip' => $trip, 'large' => true])

            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mt-4">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h1 class="h2 fw-bold mb-0">{{ $trip->title }}</h1>
                        <span class="badge text-bg-light border">★ {{ $trip->averageRating() }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 text-secondary small">
                        @include('partials.avatar', ['name' => $trip->author->username, 'size' => 24])
                        <span>{{ $trip->author->username }} · {{ $trip->created_at->translatedFormat('j F Y') }}</span>
                    </div>
                </div>
                @includeIf('partials.trip-owner-actions', ['trip' => $trip])
            </div>

            @if ($trip->description !== '')
                <p class="prose fs-5 mt-4">{{ $trip->description }}</p>
            @endif

            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h6 fw-bold mb-2">Место</h2>
                            <div class="mb-2">{{ $trip->location_name }}</div>
                            <div class="text-secondary small mb-3">
                                Координаты: {{ $trip->latitude }}, {{ $trip->longitude }}
                            </div>
                            <a href="{{ $trip->mapUrl() }}" target="_blank" rel="noopener"
                               class="btn btn-outline-primary btn-sm">Открыть на карте</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h6 fw-bold mb-2">Стоимость</h2>
                            <div class="fs-4 fw-bold">
                                {{ $trip->cost_rub !== null ? number_format($trip->cost_rub, 0, '.', ' ').' ₽' : 'Не указана' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h2 class="h6 fw-bold mb-3">Оценки</h2>
                    @include('partials.ratings', ['trip' => $trip])
                </div>
            </div>
        </div>
    </div>
@endsection
