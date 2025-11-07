<x-layout>
    <x-error-message/>
      
     <div class="container">
    
      <x-search/>
      
    </div>
    
    <div class="container mt-4">
      
      <div class="d-flex justify-content-center"><x-message/></div>

        <div class="row mt-5">
            <div class="col-12 mt-4">
                <h1 class="h1-home">{{ __('ui.welcome_to') }} Presto.it</h1>
            </div>
            
            <div class="my-3 text-center mt-4">
                @auth
                    <a href="{{ route('article.create') }}" class="btn btn-create fw-bolder">{{ __('ui.articleCreate') }}</a>
                @endauth
            </div>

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
