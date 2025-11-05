<x-layout title="Accedi">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<div class="container mt-5">
    <div class="row justify-content-center">
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

         <div class="col-lg-8">
            <img src="images/foto-accedi.jpg" class="logo-register" alt="Presto.it">
        </div>

        <div class="col-lg-4">
            <h1 class="">Accedi</h1>

            <span class="reg-label text-center">Prima volta su Presto.it?</span>
            <a class="text-center" href="{{ route('register') }}">Crea un account</a>
            <br>
            <br>
            <form method="POST" action="{{route('login')}}">
                @csrf
                <div class='col-12'>
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{old('email')}}">
                </div>

                <div class='col-12'>
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>
                
                <div class="col-12 mt-5 text-center">
                    <button type="submit" class="btn fw-bolder btn-create">Accedi</button>
                </div>
                <div class="d-flex justify-content-center gap-2">
                <a href="{{ url('/auth/google') }}"
                    class="btn d-flex align-items-center justify-content-center"
                    style="background-color: #db4437; color: white; width: 48px; height: 48px; border-radius: 50%;">
                    <i class="fab fa-google"></i>
                </a>
                </div>
                 <div class="d-flex justify-content-center gap-2">
                <button><a href="{{ url('/auth/github') }}"
                    class="btn d-flex align-items-center justify-content-center"
                    
                    {{-- style="background-color: #333; color: white; width: 48px; height: 48px; border-radius: 50%;"> --}}
                    <i class="fab fa-instagram"></i>
                </a></button></div>
                <div>
                <a href="{{ url('/auth/facebook') }}"
                    class="btn d-flex align-items-center justify-content-center"
                    style="background-color: #1877F2; color: white; width: 48px; height: 48px; border-radius: 50%;">
                    <i class="fab fa-facebook-f"></i>
                </a>
                </div>
            </form>
        </div>
    </div>
</div>

</x-layout>    


