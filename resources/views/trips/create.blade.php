@extends('layouts.app')

@section('title', 'Новое путешествие — '.config('app.name'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <h1 class="h3 fw-bold mb-4">Новое путешествие</h1>
            <div class="card">
                <div class="card-body p-4 p-lg-5">
                    @include('partials.trip-form', [
                        'action' => route('trips.store'),
                        'method' => 'POST',
                        'submitLabel' => 'Добавить',
                        'cancelUrl' => route('trips.mine'),
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
