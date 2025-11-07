<x-layout>
     <div class="container">
        <x-search/>
    </div>
    <div class="container-fluid">
        <div class="row justify-content-center align-items-center text-center ">
            <div class="col-12 mt-5">
                <h2 class="display-1">{{ __('ui.allArticles') }}</h2>
            </div>

        </div>
        <div class="row justify-content-center align-items-stretch text-center py-5">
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
    <div class="d-flex justify-content-center">
        <div>{{$articles->links()}}</div>
    </div>
</x-layout>