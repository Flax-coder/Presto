
<x-layout>

    <div class="container mt-5">
        <div class="row mt-5">
            <div class="col-12 mt-5">
                <h1 class="h1-home">Benvenuti su Presto.it</h1>
            </div>
            <div class="my-3">
                @auth
                    <a href="{{ route('create.article') }}" class="btn btn-dark"></a>
                @endauth
            </div>
        </div>
    </div>

</x-layout>
