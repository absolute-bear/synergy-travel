@php
    $trip = $trip ?? null;
    $ratings = [
        'rating_transport' => 'Удобство передвижения',
        'rating_safety' => 'Безопасность',
        'rating_population' => 'Населённость',
        'rating_vegetation' => 'Растительность',
    ];
@endphp

<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        <div class="col-12">
            <label for="title" class="form-label">Название</label>
            <input type="text" id="title" name="title" value="{{ old('title', $trip?->title) }}"
                   class="form-control form-control-lg @error('title') is-invalid @enderror" required autofocus>
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="location_name" class="form-label">Место</label>
            <input type="text" id="location_name" name="location_name" value="{{ old('location_name', $trip?->location_name) }}"
                   class="form-control @error('location_name') is-invalid @enderror" required>
            @error('location_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
            <label for="latitude" class="form-label">Широта</label>
            <input type="number" step="any" id="latitude" name="latitude" value="{{ old('latitude', $trip?->latitude) }}"
                   class="form-control @error('latitude') is-invalid @enderror" required placeholder="55.75">
            @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
            <label for="longitude" class="form-label">Долгота</label>
            <input type="number" step="any" id="longitude" name="longitude" value="{{ old('longitude', $trip?->longitude) }}"
                   class="form-control @error('longitude') is-invalid @enderror" required placeholder="37.62">
            @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Описание</label>
            <textarea id="description" name="description" rows="5"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $trip?->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label for="cost_rub" class="form-label">Стоимость, ₽</label>
            <input type="number" min="0" id="cost_rub" name="cost_rub" value="{{ old('cost_rub', $trip?->cost_rub) }}"
                   class="form-control @error('cost_rub') is-invalid @enderror" placeholder="не указано">
            @error('cost_rub')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        @foreach ($ratings as $field => $label)
            <div class="col-md-2 col-6">
                <label for="{{ $field }}" class="form-label small">{{ $label }}</label>
                <select id="{{ $field }}" name="{{ $field }}" class="form-select @error($field) is-invalid @enderror">
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" @selected((int) old($field, $trip?->{$field} ?? 3) === $i)>{{ $i }}</option>
                    @endfor
                </select>
                @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endforeach
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        <a href="{{ $cancelUrl }}" class="btn btn-outline-secondary">Отмена</a>
    </div>
</form>
