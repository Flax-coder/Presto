 <div class="form-search">
    <form action="{{route('article.search')}}" role="search" method="GET">
        <div class="input-group-lg d-flex">
            <input type="search" name="query" class="input-search fs-5" placeholder="Search" aria-label="search">
                <button type="submit" class="btn-search btn-outline-success fw-bolder" id="basic-addon2">{{ __('ui.search') }}</button>
        </div>
    </form>
 </div>