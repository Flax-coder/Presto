<div>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <div class="image-container">
                    <img src="https://cdn.sologo.ai/temp24h/logo/1a183660-b322-428f-9534-574a45c23acd.png?x-oss-process=image/crop,x_0,y_0,w_400,h_300" alt="" class="logo">
                </div>
            </a>                   
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav w-100">
                    <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Presto.it</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="#">Articoli</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contatti</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Lavora con noi</a>
                        </li>
                    
                        <li class="nav-item dropdown justify-content-end">
                            <a href="#" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Ciao, {{ Auth::user()->name }}!
                            </a>
                            
                            <form action="/logout" method="POST">
                            @csrf
                            <button class="dropdown-item">Esci</button>
                            </form>                   
                            
                        </li>                                           
                    @else                        
                        <li class="nav-item dropdown d-flex justify-content-end w-100">
                            <a href="#" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Ciao nuovo utente!
                            </a>
                                
                            <ul class="dropdown-menu">
                                <li><a href="{{ route('login') }}" class="dropdown-item">Accedi</a></li>
                                    <hr class="dropdown-divider">
                                <li><a href="{{ route('register') }} " class="dropdown-item">Registrati</a></li>
                            </ul>
                        </li>                                                
                    @endauth
                </ul>
            </div>
        </div>   
    </nav>
</div>