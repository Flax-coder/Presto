<x-layout>
    <x-error-message/>
    
    <div class="container mt-4">
      <x-message/>
        <div class="row mt-5">
            <div class="col-12 mt-4">
                <h1 class="h1-home">Benvenuti su Presto.it</h1>
            </div>
            <div class="my-3 text-center mt-4">
                @auth
                    <a href="{{ route('article.create') }}" class="btn btn-primary fw-bolder">Crea Articolo</a>
                @endauth
            </div>
           
            <div class="row justify-content-center align-items-center py-5 mt-3">
              @forelse ($articles as $article)
                  
              <div class="col-12 col-md-3">
                <x-card :article="$article" />
              </div>
              @empty
              <div class="col-12">
                <h3 class="text-center">Non sono ancora stati creati articoli</h3>
              </div>                  
              @endforelse
            </div>
        </div>
    </div>
</x-layout>
