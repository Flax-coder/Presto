<div class="card mx-auto card-w shadow text-center mb-3">
    <img src="https://picsum.photos/200" class="card-img-top" alt="Immagine dell'articolo {{$article->title}}">
    <div class="card-body">
        <h4 class="card-title">{{ $article->title }}</h4>
        <h5 class="card-subtitle text-body-secondary">{{ Number::currency($article->price, in: 'EUR', locale: 'it') }}</h5>
        <div class="d-flex justify-content-evenly align-items-center mt-5">
            <a class="btn btn-primary" href="{{ route('article.show', compact('article')) }}">Dettaglio</a>
            <a class="btn btn-outline-info" href="{{ route('byCategory', ['category' => $article->category]) }}">{{ $article->category->name }}</a>
        </div>
    </div>
</div>

