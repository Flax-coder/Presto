<x-layout title="Accedi">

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
                
            </form>
        </div>
    </div>
</div>

</x-layout>    


