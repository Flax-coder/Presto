<div>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <div class="image-container">
            <a href="{{ route('homepage') }}"><img src="https://cdn.sologo.ai/temp24h/logo/1a183660-b322-428f-9534-574a45c23acd.png?x-oss-process=image/crop,x_0,y_0,w_400,h_300" alt="" class="logo"></a>
                </div>
            </a>                   
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav w-100">
                    <li class="nav-item">
                    <a class="nav-link active fw-bolder text-white" aria-current="page" href="{{ route('homepage') }}">Presto.it</a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a class="nav-link fw-bolder text-white" href="{{route('article.index')}}">Articoli</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bolder text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Categorie</a>
                        <ul class="dropdown-menu">
                            @foreach ($categories as $category)
                                <li>
                                    <a href="{{ route('byCategory', ['category' => $category]) }}" class="dropdown-item text-capitalize">{{ $category->name }}</a>
                                </li>
                                @if (!$loop->last)
                                    <hr class="dropdown-divider">
                                @endif
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bolder text-white" href="#">Contatti</a>
                    </li>
                    <li class="nav-item fw-bolder">
                        <a class="nav-link fw-bolder text-white text-nowrap" href="#">Lavora con noi</a>
                    </li>
                    <li class="nav-item dropdown d-flex justify-content-end w-100">
                        <a class="nav-link dropdown-toggle fw-bolder text-white" href="#"
                        role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                            Benvenuto, {{ Auth::user()->name }}!
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('article.create') }}">Crea Articolo</a></li>
                            <li>
                            <form action="/logout" method="POST">
                            @csrf
                            <button class="dropdown-item">Esci</button>
                            </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item dropdown d-flex justify-content-end w-100">
                        <a class="nav-link fw-bolder text-danger" href="{{ route('login') }}">Accedi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bolder text-danger" href="{{ route('register') }}">Registrati</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>   
    </nav>
</div>



