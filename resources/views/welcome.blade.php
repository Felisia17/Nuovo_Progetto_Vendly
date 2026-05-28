<x-layout>
    @if (session()->has('errorMessage'))
    <div class="alert alert-danger text-center shadow rounded w-50">
        {{  session('errorMessage') }}
    </div>
    @endif

    <div class="row height-custom justify-content align-items-center py-5 container-fluid text-center bg-body-tertiary">
    @forelse ($articles as $article )
    <div class="col-12 col-md-3">
        <x-card :article="$article"/>
    </div>
        
    @empty
    <div class="col-12">
        <h3 class="display-6 text-center">
            Nessun annuncio creato
        </h3>
    </div>
        
    @endforelse
</div>
    <div class="container-fluid text-center bg-body-tertiary">
        <div class="row vh-100 justify-content-center align-items-center">
            <div class="col-12">
                <h1 class="display-4">VENDLY.IT</h1>
                <div class="my-3">
                    @auth
                        <a class="btn btn-dark" href="{{ route('create.article') }}">Pubblica un articolo</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-layout>


