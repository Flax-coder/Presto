<x-layout title="Accedi">

<div class="container mt-5">
    <div class="row">
        <h1>Accedi</h1>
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
                
                <div class="col-12 mt-5">
                    <button type="submit" class="btn btn-primary">Accedi</button>
                </div>
            </form>
        </div>
    </div>
</div>

</x-layout>    


