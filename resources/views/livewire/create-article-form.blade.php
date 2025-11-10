<div>
    <br>
    <x-success/>
    <form class="bg-body-tertiary shadow rounded p-5 my-5" wire:submit="save">
        {{-- inserimento titolo --}}
        <div class="mb-3">
            <label for="title" class="form-label">{{ __('ui.title') }}:</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" wire:model.blur="title">
            @error('title')
                <span class="small text-danger">{{ $message }}</span>
            @enderror
        </div>
        {{-- inserimento immagine --}}
        <div class="mb-3">
            <input type="file" wire:model.live="temporary_images" multiple 
            class="form-control shadow @error('temporary_images.*') is-invalid @enderror" placeholder="Img/">
            @error('temporary_images.*')
              <p class="fst-italic text-danger">{{ $message }}</p>
            @enderror
             @error('temporary_images')
              <p class="fst-italic text-danger">{{ $message }}</p>
            @enderror 
        </div>
        @if(!empty($images))
        <div class="row">
            <div class="col-12">
                <p>Photo preview:</p>
                <div class="row border border-4 rounded shadow py-4">
                    @foreach ($images as $key => $image)
                        <div class="col d-flex flex-column align-items-center my-3">
                            <div class="img-preview mx-auto shadow rounded"
                                style="background-image: url({{ $image->temporaryUrl() }});">
                            </div>
                            <button type="button" class="btn mt-1 btn-danger" wire:click="removeImage({{ $key }})">Elimina</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        {{-- inserimento descrizione --}}
        <div class="mb-3">
            <label for="description" class="form-label">{{ __('ui.description') }}:</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" cols="30" rows="10" wire:model.blur="description"></textarea>
            @error('description')
                <span class="small text-danger">{{ $message }}</span>
            @enderror
        </div>
        {{-- inserimento categoria --}}
        <div class="mb-3">
            <label for="price" class="form-label">{{ __('ui.category') }}:</label>
            <select name="" id="category" wire:model.blur="category" class="form-control @error('category') is-invalid @enderror">
                <option>{{ __('ui.categorySelect') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ __("ui.$category->name") }}</option>
                @endforeach
            </select>
            @error('category')
                <span class="small text-danger">{{ $message }}</span>
            @enderror
        </div>
        {{-- inserimento prezzo --}}
         <div class="mb-3">
            <label for="price" class="form-label">{{ __('ui.price') }}:</label>
            <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" wire:model.blur="price">
            @error('price')
                <span class="small text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-create fw-bolder" id="tornaSu">
                {{ __('ui.articleCreate') }}
            </button>
            <script>
            document.getElementById('tornaSu').addEventListener('click', function() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
            </script>
        </div>
    </form>
</div>
