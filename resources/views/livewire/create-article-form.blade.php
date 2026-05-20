

@if (session()->has('success'))
    <div class="alert alert-success text-center">
        {{ session('success') }}
    </div>
@endif

    <form class="bg-body-tertiary shadow rounded p-5 my-5"
      wire:submit.prevent="store">

    <div class="mb-3">
        <label class="form-label">Titolo:</label>
        <input type="text" class="form-control" wire:model="title">
    </div>

    <div class="mb-3">
        <label class="form-label">Descrizione:</label>
        <textarea class="form-control" wire:model="description"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Prezzo:</label>
        <input type="text" class="form-control" wire:model="price">
    </div>

    <div class="mb-3">
        <select wire:model="category" class="form-control">
            <option value="">Seleziona una categoria</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-dark">
        Crea
    </button>

</form>


