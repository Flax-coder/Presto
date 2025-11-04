<div>
    <nav class="navbar navbar-expand-lg w-100 fixed-top">

        @php
        $current = session('locale', app()->getLocale());
        @endphp

        <div class="dropdown ms-3">
            <a 
                class="nav-link dropdown-toggle fw-bolder" href="#"
                role="button" 
                data-bs-toggle="dropdown"
                aria-expanded="false"
                >
                    {{ strtoupper($current) }}.
            </a>
                <ul class="dropdown-menu" style="min-width: 10px">
                            
                    <li>
                        <a class="dropdown-item"><x-_locale lang="en" /></a>
                    </li>
                             
                    <li>
                        <a class="dropdown-item"><x-_locale lang="it" /></a>
                    </li>
                            
                    <li>
                        <a class="dropdown-item"><x-_locale lang="es" /></a>
                    </li>
                </ul>
        </div>
        
        <div class="d-flex p-0 position-relative w-100">
            <div class="image-container position-relative start-0">
                <a href="{{ route('homepage') }}">
                    <img src="{{ asset('images/Logo.png') }}" class="logo" alt="Presto.it">
                </a>
            </div>
                               
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="container-fluid">
                    <div class="row d-flex justify-content-around ms-5 nav-items">
                        @auth
                        <div class="nav-item col-lg-2">
                            <a class="nav-link fw-bolder" href="{{route('article.index')}}">{{ __('ui.articles') }}</a>
                        </div>
                        <div class="nav-item col-lg-2 h-100 dropdown">
                            <a class="nav-link dropdown-toggle fw-bolder" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ __('ui.categories') }}</a>
                            <ul class="dropdown-menu">
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="{{ route('byCategory', ['category' => $category]) }}" class="dropdown-item text-capitalize">{{ __("ui.$category->name") }}</a>
                                    </li>
                                    @if (!$loop->last)
                                        <hr class="dropdown-divider">
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                        <div class="nav-item col-lg-2 h-100">
                            <a class="nav-link fw-bolder" href="#">{{ __('ui.contacts') }}</a>
                        </div>
                        <div class="nav-item fw-bolder col-lg-2 h-100">
                            <a class="nav-link fw-bolder text-nowrap" href="#">{{ __('ui.workWithUs') }}</a>
                        </div>

                        <div class="dropdown-menu nav-user col-lg-2 d-flex position-relative">
                        <a 
                            class="nav-link-user dropdown-toggle fw-bolder" href="#"
                            role="button" 
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                                {{ __('ui.welcome') }}, {{ Auth::user()->name }}!
                            </a>
                        <ul class="dropdown-menu dropdown-menu-end">                            
                            <li>
                                <a class="dropdown-item" href="{{ route('article.create') }}">{{ __('ui.articleCreate') }}</a>
                            </li>
                            @if(Auth::user()->is_revisor)
                            <li>
                                <a class="dropdown-item" href="{{ route('revisor.index') }}">{{ __('ui.revisorZone') }}
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ \App\Models\Article::toBeRevisedCount() }}</span> 
                                </a>
                            </li>
                            @endif                            
                            <li>
                            <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item">{{ __('ui.logOut') }}</button>
                            </form>
                            </li>
                        </ul>
                    </div>
                    @else
                    <div class="nav-user1 dropdown d-flex">
                        <div class="nav-item dropdown col-lg-2 d-flex justify-content-end me-5">
                            <a class="nav-link fw-bolder regist_login text-nowrap" href="{{ route('login') }}">{{ __('ui.logIn') }}</a>
                        </div>
                        <div class="nav-item col-lg-2">
                            <a class="nav-link fw-bolder regist_login" href="{{ route('register') }}">{{ __('ui.register') }}</a>
                        </div>
                    </div>
                    @endauth
                    </div>
                </div>                
            </div>
        </div>   
    </nav>
</div>







