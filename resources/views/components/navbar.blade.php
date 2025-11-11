<div>
    <nav class="navbar navbar-expand-lg navbar-dark w-100 fixed-top">
        <div class="container-fluid p-0">

            @php

            $current = session('locale', app()->getLocale());
            $flags = [
                'en' => asset('images/unKingFlag.png'),
                'it' => asset('images/italy.png'),
                'es' => asset('images/spainFlag.png'),
            ];

            @endphp

            <a href="{{ route('homepage') }}" class="navbar-brand mx-auto d-flex align-items-center justify-content-center">
                <img src="{{ asset('images/Logo.png') }}" class="logo" alt="Presto.it">
            </a>
            
            <button 
                class="navbar-toggler me-2" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" 
                aria-controls="navbarNav" 
                aria-expanded="false" 
                aria-label="Toggle navigation"
                >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                @auth
                <div class="row d-flex flex-wrap justify-content-between align-items-center w-100 nav-items">
                    <div class="nav-item text-center col-6 col-md-4 col-lg-2">
                        <a class="nav-link fw-bolder" href="{{route('article.index')}}">{{ __('ui.articles') }}</a>
                    </div>
                    <div class="nav-item text-center col-6 col-md-4 col-lg-2 h-100 dropdown">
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
                    <div class="nav-item text-center col-6 col-md-4 col-lg-2">
                        <a class="nav-link fw-bolder" href="{{ route('contacts') }}">{{ __('ui.contacts') }}</a>
                    </div>

                    <div class="nav-item p-0 col-6 col-md-4 col-lg-2 text-center dropdown">
                        <a 
                            class="nav-link-user nav-link dropdown-toggle fw-bolder d-flex align-items-center" href="#"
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
                                <a class="dropdown-item position-relative" href="{{ route('revisor.index') }}">{{ __('ui.revisorZone') }}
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
                    <div class="dropdown col-6 col-md-4 col-lg-1 d-flex justify-content-end p-0 me-5">
                        <a 
                            class="nav-link dropdown-toggle fw-bolder" href="#"
                            role="button" 
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            >
                            <img src="{{ $flags[$current] }}" alt="{{ $current }} flag" width="30" height="27">
                            <span>{{ strtoupper($current) }}.</span>
                        </a>
                        <ul class="dropdown-menu" style="min-width: 10px">                            
                            <li><a class="dropdown-item" href="{{ route('setLocale', 'en') }}"><x-_locale lang="en" /></a></li>
                            <li><a class="dropdown-item" href="{{ route('setLocale', 'it') }}"><x-_locale lang="it" /></a></li>
                            <li><a class="dropdown-item" href="{{ route('setLocale', 'es') }}"><x-_locale lang="es" /></a></li>
                        </ul>
                    </div>
                </div>
                @else
                <div class="row nav-user1 dropdown w-100 ms-5 d-flex justify-content-end">
                    <div class="dropdown col-6 col-md-4 col-lg-1 d-flex justify-content-end p-0 me-5">
                        <a 
                            class="nav-link dropdown-toggle fw-bolder" href="#"
                            role="button" 
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            >
                            <img src="{{ $flags[$current] }}" alt="{{ $current }} flag" width="30" height="27">
                            <span>{{ strtoupper($current) }}.</span>
                        </a>
                        <ul class="dropdown-menu" style="min-width: 10px">                            
                            <li><a class="dropdown-item" href="{{ route('setLocale', 'en') }}"><x-_locale lang="en" /></a></li>
                            <li><a class="dropdown-item" href="{{ route('setLocale', 'it') }}"><x-_locale lang="it" /></a></li>
                            <li><a class="dropdown-item" href="{{ route('setLocale', 'es') }}"><x-_locale lang="es" /></a></li>
                        </ul>
                    </div>
                </div>
                @endauth                
            </div>
        </div>        
    </nav>
</div>







