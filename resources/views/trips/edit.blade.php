@extends('layouts.app')

@section('title', 'Редактирование — '.config('app.name'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <h1 class="h3 fw-bold mb-4">Редактирование путешествия</h1>
            <div class="card">
                <div class="card-body p-4 p-lg-5">
                    @include('partials.trip-form', [
                        'trip' => $trip,
                        'action' => route('trips.update', $trip),
                        'method' => 'PUT',
                        'submitLabel' => 'Сохранить',
                        'cancelUrl' => route('trips.show', $trip),
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
