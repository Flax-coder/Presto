<layout>

<div class="container mt-5">
    <div class="row">
        <h1>Accedi</h1>
        <div class="col-lg-4">
            <form method="POST" action="{{route('homepage')}}">
                @csrf

                <div class='col-12'>
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{old('email')}}">
                </div>

                <div class='col-12'>
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control">
                </div>
                
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Accedi</button>
                </div>
            
        
            </form>
        </div>
    </div>
</div>


</layout>    