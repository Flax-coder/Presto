<div>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid p-0">
            <a class="navbar-brand" href="#">
                <div class="image-container">
                <a href="{{ route('homepage') }}">
                    <img src="{{ asset('images/Logo.png') }}" class="logo" alt="Presto.it">
                </a>
                </div>
            </a>                   
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav w-100 mt-2 ms-5">
                    @auth
                    <li class="nav-item ms-5">
                        <a class="nav-link fw-bolder" href="{{route('article.index')}}">Articoli</a>
                    </li>
                    <li class="nav-item ms-5 dropdown">
                        <a class="nav-link dropdown-toggle fw-bolder" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Categorie</a>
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
                    <li class="nav-item ms-5">
                        <a class="nav-link fw-bolder" href="#">Contatti</a>
                    </li>
                    <li class="nav-item fw-bolder ms-5">
                        <a class="nav-link fw-bolder text-nowrap" href="#">Lavora con noi</a>
                    </li>

                    <div class="form-search">
                        <form action="{{route('article.search')}}" role="search" method="GET">
                            <div class="input-group-lg d-flex">
                                <input type="search" name="query" class="form-control input-search" placeholder="Search" aria-label="search">
                                <button type="submit" class="input-group-text btn btn-outline-success" id="basic-addon2">Search</button>
                            </div>
                        </form>
                    </div>
                    
                    
                    <li class="nav-item dropdown d-flex justify-content-end w-100 me-4">
                        <a class="nav-link dropdown-toggle fw-bolder" href="#"
                        role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                            Benvenuto, {{ Auth::user()->name }}!
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            
                            <li><a class="dropdown-item" href="{{ route('article.create') }}">Crea Articolo</a></li>
                             @if(Auth::user()->is_revisor)
                            <li><a class="dropdown-item" href="{{ route('revisor.index') }}">Zona revisore
                               <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ \App\Models\Article::toBeRevisedCount() }}</span> 
                            </a></li>
                            @endif
                            
                            <li>
                            <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item">Esci</button>
                            </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item dropdown d-flex justify-content-end w-100">
                        <a class="nav-link fw-bolder regist_login" href="{{ route('login') }}">Accedi</a>
                    </li>
                    <li class="nav-item me-5">
                        <a class="nav-link fw-bolder regist_login" href="{{ route('register') }}">Registrati</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>   
    </nav>
</div>



