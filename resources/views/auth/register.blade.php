<x-layout title="Registrati">

<div class="container mt-5">
    <div class="row">
        <h1>Registrati</h1>
        @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
        <div class="col-lg-4">
            <form method="POST" action="{{route('register')}}">
                @csrf
                <div class='col-12'>
                    <label for="name">Nome</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{old('name')}}">
                    @error('name')
                            <span class="small text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class='col-12'>
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{old('email')}}">
                    @error('email')
                            <span class="small text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class='col-12'>
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control">
                    @error('email')
                            <span class="small text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class='col-12'>
                    <label for="password-confirmation">Conferma Password</label>
                    <input type="password" name="password_confirmation" id="password-confirmation" class="form-control">
                    @error('email')
                            <span class="small text-danger">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="col-12 mt-5">
                    <button type="submit" class="btn btn-primary">Registrati</button>
                </div>
            </form>
        </div>
    </div>
</div>


</x-layout>   