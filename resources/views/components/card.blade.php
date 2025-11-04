<div class="card mx-auto card-w shadow text-center mb-3">
    <img 
        src="{{ $article->images->isNotEmpty() ? $article->images->first()->getUrl(300, 300) : 'https://picsum.photos/200' }}" 
        class="card-img-top" 
        alt="Immagine dell'articolo {{$article->title}}"
        >
    <div class="card-body">
        <h4 class="card-title">{{ $article->title }}</h4>
        <h5 class="card-subtitle text-body-secondary">{{ Number::currency($article->price, in: 'EUR', locale: 'it') }}</h5>
        <div class="d-flex flex-column justify-content-evenly align-items-start mt-5">
            <a class="btn card-btn m-1" href="{{ route('byCategory', ['category' => $article->category]) }}"
                >{{ __('ui.' . $article->category->name) }}
            </a>
            <a class="btn card-btn m-1" href="{{ route('article.show', compact('article')) }}">{{ __('ui.details') }}</a>
        </div>
    </div>
</div>

