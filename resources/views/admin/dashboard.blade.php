<x-layout>
    <div class="container py-5">

        <h1 class="mb-4">Dashboard Admin</h1>

        <h3>Richieste Admin</h3>
        @foreach($admins as $user)
            <form method="POST" action="{{ route('admin.setAdmin', $user) }}">
                @csrf
                @method('PATCH')
                {{ $user->name }}
                <button class="btn btn-success btn-sm">Rendi Admin</button>
            </form>
        @endforeach

        <hr>

        <h3>Richieste Revisori</h3>
        @foreach($revisors as $user)
            <form method="POST" action="{{ route('admin.setRevisor', $user) }}">
                @csrf
                @method('PATCH')
                {{ $user->name }}
                <button class="btn btn-warning btn-sm">Rendi Revisore</button>
            </form>
        @endforeach

        <hr>

        <h3>Richieste Writer</h3>
        @foreach($writers as $user)
            <form method="POST" action="{{ route('admin.setWriter', $user) }}">
                @csrf
                @method('PATCH')
                {{ $user->name }}
                <button class="btn btn-primary btn-sm">Rendi Writer</button>
            </form>
        @endforeach

    </div>
</x-layout>
