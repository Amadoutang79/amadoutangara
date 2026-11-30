@extends('layouts.app')

@section('title', 'Mes Projets - Amadou Tangara')

@section('content')
<section class="hero page-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center hero-content" data-aos="fade-up">
                <div class="badge-hero"><i class="fas fa-project-diagram me-2"></i>MES PROJETS</div>
                <h1>Découvrez mes <span class="highlight">réalisations</span></h1>
                <p>Des solutions concrètes pour des besoins réels dans l'éducation, la santé, le commerce et la gestion.</p>
            </div>
        </div>
    </div>
</section>

<!-- ========== FILTRES ========== -->
<section style="padding:0 0 40px;">
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <button class="btn btn-outline-primary active" type="button" data-filter="all" aria-pressed="true" style="border-color:rgba(102,126,234,0.3);color:#fff;border-radius:50px;padding:8px 24px;transition:all 0.3s ease;">Tous</button>
                    <button class="btn btn-outline-primary" type="button" data-filter="education" aria-pressed="false" style="border-color:rgba(102,126,234,0.3);color:#fff;border-radius:50px;padding:8px 24px;transition:all 0.3s ease;">Éducation</button>
                    <button class="btn btn-outline-primary" type="button" data-filter="gestion" aria-pressed="false" style="border-color:rgba(102,126,234,0.3);color:#fff;border-radius:50px;padding:8px 24px;transition:all 0.3s ease;">Gestion</button>
                    <button class="btn btn-outline-primary" type="button" data-filter="commerce" aria-pressed="false" style="border-color:rgba(102,126,234,0.3);color:#fff;border-radius:50px;padding:8px 24px;transition:all 0.3s ease;">E-commerce</button>
                    <button class="btn btn-outline-primary" type="button" data-filter="api" aria-pressed="false" style="border-color:rgba(102,126,234,0.3);color:#fff;border-radius:50px;padding:8px 24px;transition:all 0.3s ease;">API</button>
                    <button class="btn btn-outline-primary" type="button" data-filter="outils" aria-pressed="false" style="border-color:rgba(102,126,234,0.3);color:#fff;border-radius:50px;padding:8px 24px;transition:all 0.3s ease;">Outils</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== PROJETS ========== -->
<section class="projects-section" style="padding-top:0;">
    <div class="container">
        <div class="row g-4">
            @php
                $allProjects = [
                    ['name' => 'Gestion de stock parfumerie', 'category' => 'gestion', 'category_label' => 'Gestion', 'icon' => 'spray-can-sparkles', 'color' => '#d18bff', 'desc' => 'Application de gestion commerciale pour parfumerie : catalogue, ventes, stocks et suivi des lots.', 'tech' => ['Laravel', 'PHP', 'Gestion de stock'], 'github' => 'parfumerie-stock'],
                    ['name' => 'EduConnect AI Sahel', 'category' => 'education', 'category_label' => 'Éducation', 'icon' => 'graduation-cap', 'color' => '#667eea', 'desc' => 'Projet de plateforme éducative pour l’apprentissage et la gestion scolaire.', 'tech' => ['Laravel', 'PHP', 'Éducation'], 'github' => 'educonnect-ai-sahel'],
                    ['name' => 'Système de gestion scolaire', 'category' => 'education', 'category_label' => 'Éducation', 'icon' => 'school', 'color' => '#17a2b8', 'desc' => 'Gestion des élèves, classes, matières, enseignants et notes.', 'tech' => ['PHP', 'Laravel', 'Gestion scolaire'], 'github' => 'management-school-system'],
                    ['name' => 'SiteShop', 'category' => 'commerce', 'category_label' => 'E-commerce', 'icon' => 'store', 'color' => '#ffc107', 'desc' => 'Site web e-commerce réalisé en HTML, avec pages de présentation et catalogue.', 'tech' => ['HTML', 'CSS', 'JavaScript'], 'github' => 'siteShop'],
                    ['name' => 'ISTAWAH — API REST', 'category' => 'api', 'category_label' => 'API', 'icon' => 'diagram-project', 'color' => '#28a745', 'desc' => 'API multi-utilisateurs avec authentification, rôles, permissions et gestion de projets.', 'tech' => ['Laravel', 'Sanctum', 'API REST', 'Docker'], 'github' => 'istawah'],
                    ['name' => 'Calculatrice Web', 'category' => 'outils', 'category_label' => 'Outils', 'icon' => 'calculator', 'color' => '#20c997', 'desc' => 'Calculatrice interactive développée avec JavaScript, HTML et CSS.', 'tech' => ['HTML', 'CSS', 'JavaScript'], 'github' => 'Mon-projet-calculatrice'],
                ];
            @endphp

            @foreach($allProjects as $projet)
                <div class="col-md-4 project-item" data-category="{{ $projet['category'] }}" data-aos="fade-up" data-aos-duration="600" data-aos-delay="{{ $loop->index * 50 }}">
                    <div class="project-card">
                        <div class="card-img-top portfolio-project-cover" style="--project-accent:{{ $projet['color'] }};">
                            <span class="portfolio-project-cover-icon"><i class="fas fa-{{ $projet['icon'] }}"></i></span>
                            <span class="portfolio-project-cover-label">{{ $projet['tech'][0] }} · {{ $projet['category_label'] }}</span>
                        </div>
                        <div class="card-body">
                            <span class="badge-category">{{ $projet['category_label'] }}</span>
                            <h5>{{ $projet['name'] }}</h5>
                            <p>{{ $projet['desc'] }}</p>
                            <div class="tech-stack">
                                @foreach($projet['tech'] as $tech)
                                    <span class="tech">{{ $tech }}</span>
                                @endforeach
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <a href="https://github.com/Amadoutang79/{{ $projet['github'] }}" target="_blank" rel="noopener noreferrer" class="btn-outline-custom w-100" style="padding:8px;font-size:0.8rem;justify-content:center;border-radius:50px;border:2px solid rgba(102,126,234,0.3);color:#fff;text-decoration:none;transition:all 0.3s ease;display:inline-flex;align-items:center;gap:8px;background:transparent;">
                                    <i class="fab fa-github"></i> Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .btn-outline-primary:hover,
    .btn-outline-primary.active {
        background: linear-gradient(135deg, #667eea, #764ba2) !important;
        border-color: transparent !important;
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(102,126,234,0.3);
    }
    .project-item {
        animation: fadeIn 0.5s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush
