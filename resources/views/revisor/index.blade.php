<x-layout>
    <div class="container-fluid pt-5">
        <div class="row">
            <div class="col-3">
                <div class="rounded shadow bg-body-secondary">
                    <h1 class="display-5 text-center pb-2">Revisor Dashboard</h1>
                </div>
            </div>
        </div>
        {{-- Messaggio di rifiuto o accettazione dell'articolo --}}
        @if (session()->has('message'))
        <div class="row justify-content-center">
            <div class="col-5 alert alert-success text-center shadow rounded">
                {{ session ('message') }}
            </div>
        </div>
        @endif

        @if ($article_to_check)
        <div class="row justify-content-center pt-5">
            <div class="col-md-8">
                <div class="row justify-content-center">
                    @for ($i = 0; $i < 6; $i++)
                    <div class="col-6 col-md-4 mb-4 text-center">
                        <img class="img-fluid rounded shadow" src="https://picsum.photos/300" alt="immagine segnaposto">
                    </div>

                    @endfor
                </div>
            </div>
            <div class="col-md-4 ps-4 d-flex flex-column justify-content-beetween">
                <div>
                    <h1>{{ $article_to_check->title }}</h1>
                    <h3>Autore: {{ $article_to_check->user->name }}</h3>
                    <h4>{{ $article_to_check->price }} €</h4>
                    <h4 class="fst-italic text-muted"># {{ $article_to_check->category->name }}</h4>
                    <p class="h6">{{ $article_to_check->description }}</p>
                </div>
                <div class="d-flex pb-4 justify-content-around">
                    <form action="{{route('reject', ['article' => $article_to_check]) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-danger py-2 px-5 fw-bold">Rifiuta</button>
                    </form>
                    <form action="{{route('accept', ['article' => $article_to_check]) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-success py-2 px-5 fw-bold">Accetta</button>
                    </form>
                </div>
            </div>
        </div>
        @else
        <div class="row justify-content-center align-items-center text-center">
            <div class="col-12">
                <h1 class="fst-italic display-4">Nessun articolo da revisionare</h1>
                <a class="mt-5 btn btn-success" href="{{route('homepage')}}">Torna all'homepage</a>
            </div>
        </div>            
        @endif

        <table class="table table-bordered mt-5">
                <thead>
                    <tr>
                        <th>Titolo</th>
                        <th>Categoria</th>
                        <th>Creazione</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($article_accepted as $article_accepted )
                    <tr>
                        <td>{{ $article_accepted->title }}</td>
                        <td>{{ $article_accepted->category->name }}</td>
                        <td>{{ $article_accepted->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            <form action="{{ route('undo', $article_accepted) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-danger">Undo</button>
                            </form>
                        </td>
                    </tr>                    
                    @endforeach    
                </tbody>
        </table>

        <table class="table table-bordered mt-5">
                <thead>
                    <tr>
                        <th>Titolo</th>
                        <th>Categoria</th>
                        <th>Creazione</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($article_rejected as $article_rejected )
                    <tr>
                        <td>{{ $article_rejected->title }}</td>
                        <td>{{ $article_rejected->category->name }}</td>
                        <td>{{ $article_rejected->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            <form action="{{ route('undo', $article_rejected) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-danger">Undo</button>
                            </form>
                        </td>
                    </tr>                    
                    @endforeach    
                </tbody>
        </table>
    </div>
</x-layout>