<x-layout>
    <div class="container-fluid pt-5">
        <div class="row d-flex justify-content-center">
            <div class="col-6 rev-dashboard">
               <div class="rounded shadow text-nowrap">
                    <h1 class="display-5 text-center pb-2 fw-bold">Revisor Dashboard</h1>
                </div>
            </div>
        </div>
        {{-- Messaggio di rifiuto o accettazione dell'articolo --}}
        @if (session()->has('message'))
        <div class="row justify-content-center mt-2">
            <div class="col-5 alert alert-success text-center shadow rounded">
                {{ session ('message') }}
            </div>
        </div>
        @endif

        @if ($article_to_check)
        <div class="row justify-content-center pt-5">
            <div class="col-md-8">
                <div class="row justify-content-center">
                    @if ($article_to_check->images->count())
                        @foreach ($article_to_check->images as $key => $image)
                            <div class="col-6">
                                <div class="card mb-3">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                            <img src="{{ $image->getUrl(300, 300) }}" 
                                            class="img-fluid rounded-start" 
                                            alt="Immagine {{ $key + 1 }} dell'articolo '{{ $article_to_check->title }}'">
                                        </div>
                                        <div class="col-md-5 ps-3">
                                            <div class="card-body">
                                                <h5>Labels</h5>
                                                @if ($image->labels)
                                                    @foreach ($image->labels as $label)
                                                        #{{ $label }}
                                                    @endforeach
                                                @else
                                                    <p class="fst-italic">No labels</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card-body d-flex flex-column">
                                                <h5 class="">Ratings</h5>
                                                <div class="row justify content center">
                                                    <div class="col-2">
                                                        <div class="text-center mx-auto {{ $image->adult }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-10">adult</div>
                                                </div>
                                                <div class="row justify content center">
                                                    <div class="col-2">
                                                        <div class="text-center mx-auto {{ $image->violence }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-10">violence</div>
                                                </div>
                                                <div class="row justify content center">
                                                    <div class="col-2">
                                                        <div class="text-center mx-auto {{ $image->spoof }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-10">spoof</div>
                                                </div>
                                                <div class="row justify content center">
                                                    <div class="col-2">
                                                        <div class="text-center mx-auto {{ $image->racy }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-10">racy</div>
                                                </div>
                                                <div class="row justify content center">
                                                    <div class="col-2">
                                                        <div class="text-center mx-auto {{ $image->medical }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-10">medical</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        @for ($i = 0; $i < 6; $i++)
                        <div class="col-6 col-md-4 mb-4 text-center">
                            <img class="img-fluid rounded shadow" src="https://picsum.photos/300" alt="immagine segnaposto">
                        </div>
                        @endfor
                    @endif                    
                </div>
            </div>
            <div class="col-md-4 ps-4 d-flex flex-column justify-content-beetween">
                <div>
                    <h1>{{ $article_to_check->title }}</h1>
                    <h3>{{ __('ui.author') }} : {{ $article_to_check->user->name }}</h3>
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
                <h1 class="fst-italic display-4 mt-4">{{__('ui.noArticletoCheck')}}</h1>
                <a class="mt-5 btn btn-success" href="{{route('homepage')}}">{{__('ui.backToHomepage')}}</a>
            </div>
        </div>            
        @endif

        <table class="table table-bordered mt-5">
                <thead>
                    <tr>
                        <th>{{__('ui.title')}}</th>
                        <th>{{__('ui.category')}}</th>
                        <th>{{__('ui.date')}}</th>
                        <th>Status</th>
                        <th>{{__('ui.actions')}}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($articles as $article)
                    <tr>
                        <td>{{ $article->title }}</td>
                        <td>{{ $article->category->name }}</td>
                        <td>{{ $article->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            @if ($article->is_accepted == 1)
                                Accettato
                            @elseif ($article->is_accepted == 0)
                                Non accettato
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('undo', $article) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-danger">Rivedi accettazione</button>
                            </form>
                        </td>
                    </tr>                    
                    @endforeach    
                </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {{ $articles->links() }}
        </div>
        
    </div>
</x-layout>