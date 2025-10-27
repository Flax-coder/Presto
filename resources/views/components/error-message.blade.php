@if (session()->has('errorMessage'))
    <div class="alert alert-danger text-center shadow rounded d-flex justify-content-center align-items-center fw-bolder">
        {{ session('errorMessage') }}
    </div>
@endif