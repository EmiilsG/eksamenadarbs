@extends('layouts.app')

@section('title', 'Marketplace - Pērc un pārdod droši')

@section('content')

<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">Marketplace</a>
        <div class="d-flex">
            <button type="button" class="btn btn-outline-light me-2" data-bs-toggle="modal" data-bs-target="#settingsModal" title="Iestatījumi" aria-label="Iestatījumi">&#9881;</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-light me-2">Produkti</a>
            @auth
                <a href="{{ route('favorites.index') }}" class="btn btn-outline-light me-2">Favorīti</a>
                <a href="{{ route('products.mine') }}" class="btn btn-outline-light me-2">Mani produkti</a>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-light me-2">Statistika</a>
                <a href="{{ route('conversations.index') }}" class="btn btn-outline-light me-2">Ziņojumi @if(($unreadMessagesCount ?? 0) > 0)<span class="badge bg-danger rounded-pill ms-1">{{ $unreadMessagesCount }}</span>@endif</a>
                <a href="{{ route('products.create') }}" class="btn btn-primary me-2">Pievienot produktu</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light">Izrakstīties</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Pieteikties</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Reģistrēties</a>
            @endauth
        </div>
    </div>
</nav>

<section class="bg-primary text-white py-5" style="min-height: 500px;">
    <div class="container h-100 d-flex align-items-center">
        <div class="row w-100">
            <div class="col-lg-7">
                <h1 class="display-3 fw-bold mb-3">Pērc un pārdod droši</h1>
                <p class="lead mb-4 fs-5">Mūsu platforma nodrošina drošu un uzticamu vidi preču pirkšanai un pārdošanai. Aizsargāti darījumi, pārbaudīti pārdevēji un godīgas atsauksmes.</p>
                <form method="GET" action="{{ route('products.index') }}" class="d-flex flex-column flex-sm-row gap-2 mb-3" style="max-width: 620px;">
                    <label class="visually-hidden" for="hero-search">Meklēt preces</label>
                    <input type="search" class="form-control form-control-lg" id="hero-search" name="search" value="{{ request('search') }}" placeholder="Meklēt preces pēc nosaukuma...">
                    <button type="submit" class="btn btn-light btn-lg fw-semibold flex-shrink-0">Meklēt</button>
                </form>
                <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-lg px-4 fw-semibold">Apskatīt visas preces</a>
            </div>
        </div>
    </div>
</section>

<section class="bg-light py-4 border-bottom">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-md-4">
                <div class="display-6 fw-bold text-primary">{{ $stats['products'] }}</div>
                <div class="text-muted">Sludinājumi</div>
            </div>
            <div class="col-md-4">
                <div class="display-6 fw-bold text-primary">{{ $stats['sellers'] }}</div>
                <div class="text-muted">Pārdevēji</div>
            </div>
            <div class="col-md-4">
                <div class="display-6 fw-bold text-primary">{{ $stats['reviews'] }}</div>
                <div class="text-muted">Atsauksmes</div>
            </div>
        </div>
    </div>
</section>

@if ($categories->isNotEmpty())
    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <h2 class="h3 fw-bold mb-0">Kategorijas</h2>
                <a href="{{ route('products.index') }}" class="text-decoration-none">Visas preces &rarr;</a>
            </div>
            <div class="row g-3">
                @foreach ($categories as $category)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('products.index', ['category' => $category]) }}" class="text-decoration-none">
                            <div class="card border-0 shadow-sm h-100 text-center p-3">
                                <span class="fw-semibold text-dark">{{ $category }}</span>
                                <small class="text-muted">Apskatīt preces</small>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <h2 class="h3 fw-bold mb-0">Jaunākās preces</h2>
            <a href="{{ route('products.index') }}" class="text-decoration-none">Apskatīt visas &rarr;</a>
        </div>

        @if ($latestProducts->isEmpty())
            <div class="alert alert-info mb-0">
                Pagaidām vēl nav neviena sludinājuma.
                @auth
                    <a href="{{ route('products.create') }}" class="alert-link">Pievienojiet pirmo preci!</a>
                @endauth
            </div>
        @else
            <div class="row g-4">
                @foreach ($latestProducts as $product)
                    <div class="col-md-6 col-xl-4">
                        <div class="card border-0 shadow-sm h-100 overflow-hidden">
                            <a href="{{ route('products.show', $product) }}">
                                <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-primary align-self-start mb-2">{{ $product->category ?: 'Cita' }}</span>
                                <h5 class="card-title fw-bold mb-1">{{ $product->name }}</h5>
                                <div class="small text-muted mb-2">Pārdevējs: {{ $product->user->name }}</div>
                                <p class="card-text text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($product->description, 80) }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="fs-5 fw-bold text-primary">&euro;{{ number_format($product->price, 2) }}</span>
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm">Apskatīt</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@if ($topSellers->isNotEmpty())
    <section class="py-5">
        <div class="container">
            <h2 class="h3 fw-bold mb-4">Labāk novērtētie pārdevēji</h2>
            <div class="row g-4">
                @foreach ($topSellers as $seller)
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 text-center p-4">
                            <img src="{{ $seller->profile_image_url }}" alt="{{ $seller->name }}" class="rounded-circle mb-3" style="width: 80px; height: 80px; object-fit: cover;">
                            <h5 class="card-title fw-bold mb-1">{{ $seller->name }}</h5>
                            <div class="text-warning mb-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    {{ $i <= round($seller->rating) ? '★' : '☆' }}
                                @endfor
                                <span class="text-muted small">({{ number_format($seller->rating, 1) }})</span>
                            </div>
                            <p class="text-muted small mb-3">{{ $seller->products_count }} sludinājumi</p>
                            <a href="{{ route('profile.user', $seller) }}" class="btn btn-outline-primary btn-sm">Skatīt profilu</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="display-4 mb-3">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <h5 class="card-title fw-bold">Pārdevēju vērtējumi</h5>
                        <p class="card-text text-muted">Novērtējiet pārdevējus pēc pieredzes un veidojiet uzticamu kopienu, kurā katrs dalībnieks ir pārbaudīts.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="display-4 mb-3">&#9993;</div>
                        <h5 class="card-title fw-bold">Lietotāju atsauksmes</h5>
                        <p class="card-text text-muted">Dalieties pieredzē un lasiet citu lietotāju atsauksmes, lai pieņemtu pārdomātus pirkuma lēmumus.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="display-4 mb-3">&#128737;</div>
                        <h5 class="card-title fw-bold">Droša tirdzniecība</h5>
                        <p class="card-text text-muted">Mūsu sistēma aizsargā jūsu darījumus un nodrošina, ka nauda un prece nonāk īstajās rokās.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="bg-dark text-white py-4">
    <div class="container text-center">
        <p class="mb-1">&copy; {{ date('Y') }} Marketplace. Visas tiesības aizsargātas.</p>
        <p class="mb-0 small text-muted">Droša un uzticama tirdzniecības platforma</p>
    </div>
</footer>

@endsection
