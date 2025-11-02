<div>
    <x-success/>
    <form class="bg-body-tertiary shadow rounded p-5 my-5" wire:submit="save">
        <div class="mb-3">
            <label for="title" class="form-label">Titolo</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" wire:model.blur="title">
            @error('title')
                <span class="small text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Descrizione</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" cols="30" rows="10" wire:model.blur="description"></textarea>
            @error('description')
                <span class="small text-danger">{{ $message }}</span>
            @enderror
        </div>
      
        <div class="mb-3">
            <label for="price" class="form-label">Categoria:</label>
            <select name="" id="category" wire:model.blur="category" class="form-control @error('category') is-invalid @enderror">
                <option label disabled>Seleziona una categoria</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category')
                <span class="small text-danger">{{ $message }}</span>
            @enderror
        </div>
         <div class="mb-3">
            <label for="price" class="form-label">Prezzo:</label>
            <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" wire:model.blur="price">
            @error('price')
                <span class="small text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-create fw-bolder">
                Crea
            </button>
        </div>
    </form>
</div>
