@php
    $large = $large ?? false;
@endphp
<div class="trip-cover {{ $large ? 'trip-cover-lg' : '' }}">
    <span>📍 {{ $trip->location_name }}</span>
</div>
