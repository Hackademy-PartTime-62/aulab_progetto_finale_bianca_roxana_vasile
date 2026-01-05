<x-layout>

    <div class="container py-5">

        <h1 class="mb-4">Nuovo articolo</h1>

        {{-- ERRORI DI VALIDAZIONE --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- TITOLO --}}
            <div class="mb-3">
                <label class="form-label">Titolo</label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title') }}"
                >
            </div>

            {{-- TESTO --}}
            <div class="mb-3">
                <label class="form-label">Testo</label>
                <textarea
                    name="body"
                    rows="6"
                    class="form-control"
                >{{ old('body') }}</textarea>
            </div>

            {{-- IMMAGINE --}}
            <div class="mb-3">
                <label class="form-label">Immagine</label>
                <input
                    type="file"
                    name="image"
                    class="form-control"
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Invia articolo
            </button>
        </form>

    </div>

</x-layout>
