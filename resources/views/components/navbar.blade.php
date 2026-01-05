<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">The Aulab Post</a>

        <ul class="navbar-nav ms-auto">
            {{-- HOME --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}">Home</a>
            </li>

            @auth
                {{-- NOME UTENTE --}}
                <li class="nav-item">
                    <span class="nav-link">{{ auth()->user()->name }}</span>
                </li>

                {{-- LINK ADMIN --}}
                @if(auth()->user()->is_admin)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            Admin
                        </a>
                    </li>
                @endif

                {{-- LINK REVISORE --}}
                @if(auth()->user()->is_revisor)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('revisor.dashboard') }}">
                            Revisore
                        </a>
                    </li>
                @endif

                {{-- LINK WRITER --}}
                @if(auth()->user()->is_writer)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('articles.create') }}">
                            Scrivi articolo
                        </a>
                    </li>
                @endif

                {{-- RICHIESTA REVISORE --}}
                @if(!auth()->user()->is_admin && !auth()->user()->is_revisor)
                    <li class="nav-item">
                        <form method="POST" action="{{ route('revisor.request') }}">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">
                                Diventa Revisore
                            </button>
                        </form>
                    </li>
                @endif

                {{-- LOGOUT --}}
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-link nav-link">
                            Logout
                        </button>
                    </form>
                </li>
            @else
                {{-- GUEST --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Accedi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">Registrati</a>
                </li>
            @endauth
        </ul>
    </div>
</nav>
