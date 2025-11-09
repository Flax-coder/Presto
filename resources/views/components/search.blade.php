 <div class="mt-5">
    <form action="{{route('article.search')}}" role="search" method="GET">
        <div class="form-search">
            <input type="search" name="query" class="input-search fs-4" placeholder="{{ __('ui.searchIn') }} Presto.it" aria-label="search">
                <button type="submit" class="btn-search btn-outline-success fw-bolder" id="basic-addon2">{{ __('ui.search') }}</button>
            
        </div>
    </form>
 </div>

 