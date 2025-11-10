<x-layout>

    <div class="div-homepage d-flex flex-column" style="background-image: url('{{ asset('images/img-hero.png') }}')">
        <div class="d-flex justify-content-center">
            <h1 class="h1-home">{{ __('ui.welcome_to') }} Presto.it</h1>
        </div>
        <div class="d-flex flex-column mx-5">
            <div class="my-3 mt-4 create-homepage">
                @auth
                <h2 class="text-home my-5">{{ __('ui.What are you waiting for?') }}<br>{{ __('ui.Click here to create your own article!') }}</h2>
                <a href="{{ route('article.create') }}" class="btn btn-login fw-bolder my-5">{{ __('ui.articleCreate') }}</a>
                @else
                <h2 class="text-home mt-5">{{ __('ui.What are you waiting for?') }}<br>{{ __('ui.Click here to create your own article!') }}</h2>
                <div class="buttons-mobile mb-5">
                    <a class="btn btn-login fw-bolder my-5 mx-2" href="{{ route('login') }}">{{ __('ui.logIn') }}</a>
                    <a class="btn btn-login fw-bolder my-5 mx-2" href="{{ route('register') }}">{{ __('ui.register') }}</a>
                </div>
                @endauth
            </div>
        </div>        
    </div>

    <x-error-message/>

    <div class="container">
        <x-search/>
    </div>

    <div class="container mt-4">

      <div class="d-flex justify-content-center"><x-message/></div>

            <div class="d-flex justify-content-center">
              <h3 class="my-4">{{ __('ui.lastArticles') }}:</h3>
            </div>

            <div class="row justify-content-center align-items-stretch py-1">
            @forelse ($articles as $article)
            <div class="col-12 col-md-3 my-3">
              <x-card :article="$article" />
            </div>
            @empty
            <div class="col-12">
              <h3 class="text-center">{{ __('ui.noArticlesYet') }}</h3>
            </div>
            @endforelse
            </div>
        </div>
    </div>
</x-layout>
