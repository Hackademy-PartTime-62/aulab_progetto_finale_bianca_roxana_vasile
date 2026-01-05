<x-layout>
    <div class="container py-5">
        <h1>Dashboard Revisore</h1>

        <div class="alert alert-success">
            Benvenuto revisore !
        </div>

        <h3>Articoli in attesa di revisione</h3>

        <table class="table">
            <thead>
                <tr>
                    <th>Titolo</th>
                    <th>Autore</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($articles as $article)
                    <tr>
                        <td>{{ $article->title }}</td>
                        <td>{{ $article->user->name }}</td>
                        <td>
                            <form action="{{ route('revisor.article.accept', $article) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-success btn-sm">Approva</button>
                            </form>

                            <form action="{{ route('revisor.article.reject', $article) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Rifiuta</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Nessun articolo da revisionare</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>
