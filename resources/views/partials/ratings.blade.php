@php
    $items = [
        'Удобство передвижения' => $trip->rating_transport,
        'Безопасность' => $trip->rating_safety,
        'Населённость' => $trip->rating_population,
        'Растительность' => $trip->rating_vegetation,
    ];
@endphp
<div class="row g-2">
    @foreach ($items as $label => $value)
        <div class="col-6 col-lg-3">
            <div class="rating-item h-100">
                <div class="small text-secondary">{{ $label }}</div>
                <div class="fw-bold">
                    {{ $value }}<span class="text-secondary fw-normal">/5</span>
                    <span class="text-warning">{{ str_repeat('★', $value) }}<span class="text-secondary">{{ str_repeat('★', 5 - $value) }}</span></span>
                </div>
            </div>
        </div>
    @endforeach
</div>
