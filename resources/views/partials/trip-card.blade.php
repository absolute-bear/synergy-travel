<article class="card trip-card h-100 position-relative">
    <div class="card-body d-flex flex-column">
        @include('partials.trip-cover', ['trip' => $trip])

        <h2 class="h6 mt-3 mb-1">
            <a href="{{ route('trips.show', $trip) }}" class="stretched-link text-body text-decoration-none">{{ $trip->title }}</a>
        </h2>
        <div class="small text-secondary mb-2">
            {{ $trip->author->username }} · {{ $trip->created_at->translatedFormat('j F Y') }}
        </div>

        @if ($trip->description !== '')
            <p class="small text-body-secondary mb-3">{{ \Illuminate\Support\Str::limit($trip->description, 110) }}</p>
        @endif

        <div class="mt-auto d-flex align-items-center justify-content-between small">
            <span class="fw-semibold">
                {{ $trip->cost_rub !== null ? number_format($trip->cost_rub, 0, '.', ' ').' ₽' : 'без бюджета' }}
            </span>
            <span class="text-secondary">★ {{ $trip->averageRating() }}</span>
        </div>
    </div>
</article>
