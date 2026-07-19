<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTripRequest;
use App\Http\Requests\UpdateTripRequest;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TripController extends Controller
{
    private const SORT_COLUMNS = [
        'created_at' => 'created_at',
        'title' => 'title',
        'cost_rub' => 'cost_rub',
    ];

    public function index(Request $request): View
    {
        $sortBy = array_key_exists($request->query('sort'), self::SORT_COLUMNS)
            ? $request->query('sort')
            : 'created_at';
        $order = $request->query('order') === 'asc' ? 'asc' : 'desc';
        $authorId = $request->integer('author') ?: null;

        $trips = $this->query($sortBy, $order)
            ->when($authorId, fn (Builder $q) => $q->where('user_id', $authorId))
            ->get();

        $authors = User::whereHas('trips')->orderBy('username')->get();

        return view('trips.index', [
            'trips' => $trips,
            'authors' => $authors,
            'sortBy' => $sortBy,
            'order' => $order,
            'authorId' => $authorId,
            'heading' => 'Лента путешествий',
            'mine' => false,
        ]);
    }

    public function mine(Request $request): View
    {
        $sortBy = array_key_exists($request->query('sort'), self::SORT_COLUMNS)
            ? $request->query('sort')
            : 'created_at';
        $order = $request->query('order') === 'asc' ? 'asc' : 'desc';

        $trips = $this->query($sortBy, $order)
            ->where('user_id', $request->user()->id)
            ->get();

        return view('trips.index', [
            'trips' => $trips,
            'authors' => collect(),
            'sortBy' => $sortBy,
            'order' => $order,
            'authorId' => null,
            'heading' => 'Мои путешествия',
            'mine' => true,
        ]);
    }

    public function show(Trip $trip): View
    {
        $trip->load('author');

        return view('trips.show', compact('trip'));
    }

    public function create(): View
    {
        return view('trips.create');
    }

    public function store(StoreTripRequest $request): RedirectResponse
    {
        $trip = $request->user()->trips()->create($request->validated());

        return redirect()->route('trips.show', $trip)->with('success', 'Путешествие добавлено.');
    }

    public function edit(Trip $trip): View
    {
        $this->authorize('update', $trip);

        return view('trips.edit', compact('trip'));
    }

    public function update(UpdateTripRequest $request, Trip $trip): RedirectResponse
    {
        $this->authorize('update', $trip);

        $trip->update($request->validated());

        return redirect()->route('trips.show', $trip)->with('success', 'Путешествие обновлено.');
    }

    public function destroy(Trip $trip): RedirectResponse
    {
        $this->authorize('delete', $trip);

        $trip->delete();

        return redirect()->route('trips.mine')->with('success', 'Путешествие удалено.');
    }

    private function query(string $sortBy, string $order): Builder
    {
        $column = self::SORT_COLUMNS[$sortBy];
        $query = Trip::query()->with('author');

        if ($column === 'cost_rub') {
            return $query->orderByRaw("cost_rub {$order} nulls last");
        }

        return $query->orderBy($column, $order);
    }
}
