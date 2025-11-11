<x-layout>

    <div class="container">
        <x-search/>
    </div>
    
    <div class="container">
        <div class="row py-5 justify-content-center align-items-center text-center">
            <div class="clo-12 pt-5">
                <h1 class="display-2">{{__("ui.categoryArticle")}} <span class="fst-italic fw-bold">{{__("ui.$category->name")}}</span></h1>
            </div>
        </div>
        <div class="row justify-content-center align-items-streched py-5">
            @forelse ($articles as $article)
                <div class="col-12 col-md-3">
                    <x-card :article="$article"/>
                </div>
            @empty
                <div class="col-12 text-center">
                    <h3>{{ __("ui.noArticlesYet") }}</h3>
                    @auth
                    <a href="{{ route('article.create') }}" class="btn btn-create fw-bolder my-5">{{ __("ui.articleCreate") }}</a>
                    @endauth
                </div>
            @endforelse

        </div>
    </div>
</x-layout>