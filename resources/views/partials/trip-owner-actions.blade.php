@if ($trip->isOwnedBy(auth()->user()))
    <div class="d-flex gap-2">
        <a href="{{ route('trips.edit', $trip) }}" class="btn btn-outline-secondary btn-sm">Редактировать</a>
        <form method="POST" action="{{ route('trips.destroy', $trip) }}"
              data-confirm="Удалить путешествие «{{ $trip->title }}»?">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
        </form>
    </div>
@endif
