@extends('front.layout')

@section('title', 'Accueil - Culture Béninoise')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Découvrez la Richesse Culturelle du Bénin</h1>
                    <p class="lead mb-4">Explorez le patrimoine linguistique, les traditions et l'histoire des différentes régions du Bénin à travers notre plateforme.</p>
                    <a href="{{ route('contenus.public') }}" class="btn btn-light btn-lg px-4">
                        <i class="bi bi-compass me-2"></i>Explorer les contenus
                    </a>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('images/benin-culture-hero.png') }}" alt="Culture Béninoise" class="img-fluid rounded-3" style="max-height: 400px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Statistiques -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="card culture-card border-0">
                        <div class="card-body py-4">
                            <i class="bi bi-file-text display-4 text-benin-green mb-3"></i>
                            <h3 class="fw-bold">{{ $totalContenus ?? 0 }}</h3>
                            <p class="text-muted">Contenus Culturels</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card culture-card border-0">
                        <div class="card-body py-4">
                            <i class="bi bi-translate display-4 text-benin-green mb-3"></i>
                            <h3 class="fw-bold">{{ $totalLangues ?? 0 }}</h3>
                            <p class="text-muted">Langues</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card culture-card border-0">
                        <div class="card-body py-4">
                            <i class="bi bi-geo-alt display-4 text-benin-green mb-3"></i>
                            <h3 class="fw-bold">{{ $totalRegions ?? 0 }}</h3>
                            <p class="text-muted">Régions</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card culture-card border-0">
                        <div class="card-body py-4">
                            <i class="bi bi-images display-4 text-benin-green mb-3"></i>
                            <h3 class="fw-bold">{{ $totalMedias ?? 0 }}</h3>
                            <p class="text-muted">Médias</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contenus Récents -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title fw-bold">Contenus Récents</h2>
            <div class="row">
                @forelse($recentContenus as $contenu)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card culture-card h-100">
                        @if($contenu->medias->first())
                        <img src="{{ asset('storage/' . $contenu->medias->first()->chemin) }}" class="card-img-top" alt="{{ $contenu->titre }}">
                        @else
                        <img src="{{ asset('images/default-culture.jpg') }}" class="card-img-top" alt="Image par défaut">
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="language-badge">{{ $contenu->langue->nom ?? 'Non spécifié' }}</span>
                                <span class="region-tag">{{ $contenu->region->nom_region ?? 'Non spécifié' }}</span>
                            </div>
                            <h5 class="card-title">{{ Str::limit($contenu->titre, 50) }}</h5>
                            <p class="card-text text-muted">{{ Str::limit(strip_tags($contenu->contenu), 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">{{ $contenu->created_at->diffForHumans() }}</small>
                                <a href="{{ route('contenus.show', $contenu->id) }}" class="btn-benin btn-sm">Lire plus</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                    <h4 class="text-muted mt-3">Aucun contenu disponible</h4>
                    <p class="text-muted">Revenez bientôt pour découvrir nos publications.</p>
                </div>
                @endforelse
            </div>
            
            @if($recentContenus->count() > 0)
            <div class="text-center mt-4">
                <a href="{{ route('contenus.public') }}" class="btn-benin">Voir tous les contenus</a>
            </div>
            @endif
        </div>
    </section>

    <!-- Langues -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title fw-bold">Langues du Bénin</h2>
            <div class="row">
                @forelse($langues as $langue)
                <div class="col-lg-3 col-md-4 col-6 mb-3">
                    <div class="card culture-card text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-translate display-6 text-benin-green mb-3"></i>
                            <h6 class="fw-bold">{{ $langue->nom }}</h6>
                            <small class="text-muted">{{ $langue->contenus_count ?? 0 }} contenus</small>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-4">
                    <p class="text-muted">Aucune langue disponible</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection