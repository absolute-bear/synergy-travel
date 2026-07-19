<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand text-primary" href="{{ url('/') }}">Synergy<span class="text-body">Travel</span></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Меню">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @if (Route::has('trips.index'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('trips.index') && ! request('author') ? 'active' : '' }}"
                           href="{{ route('trips.index') }}">Лента</a>
                    </li>
                @endif
                @auth
                    @if (Route::has('trips.mine'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('trips.mine') ? 'active' : '' }}"
                               href="{{ route('trips.mine') }}">Мои путешествия</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                @auth
                    @if (Route::has('trips.create'))
                        <li class="nav-item me-lg-2">
                            <a class="btn btn-primary btn-sm" href="{{ route('trips.create') }}">Добавить путешествие</a>
                        </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            @include('partials.avatar', ['name' => auth()->user()->username, 'size' => 28])
                            {{ auth()->user()->username }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Выйти</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Войти</a>
                        </li>
                    @endif
                    @if (Route::has('register'))
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Регистрация</a>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>
</nav>
