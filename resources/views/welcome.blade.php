<x-layout>

    <div class="container py-5">

        <h1 class="text-center mb-4">The Aulab Post</h1>
        <p class="text-center text-muted mb-5">
            Il tuo portale di notizie
        </p>

        @if($articles->isEmpty())
            <p class="text-center text-muted">
                Nessun articolo pubblicato al momento.
            </p>
        @else
            <div class="row">
                @foreach($articles as $article)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">

                            @if($article->image)
                                <img
                                    src="{{ asset('storage/' . $article->image) }}"
                                    class="card-img-top"
                                    alt="{{ $article->title }}"
                                >
                            @endif

                            <div class="card-body">
                                <h5 class="card-title">
                                    {{ $article->title }}
                                </h5>

                                <p class="card-text">
                                    {{ \Illuminate\Support\Str::limit($article->body, 100) }}
                                </p>
                            </div>

                            <div class="card-footer text-muted">
                                Scritto da {{ $article->user->name }}
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>

</x-layout>
