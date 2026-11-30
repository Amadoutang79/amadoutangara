@extends('layouts.app')

@section('title', 'À propos - Amadou Tangara')

@section('content')
<section class="hero page-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center hero-content" data-aos="fade-up">
                <div class="badge-hero"><i class="fas fa-user me-2"></i>À PROPOS DE MOI</div>
                <h1>Passionné par la création de <span class="highlight">solutions digitales</span></h1>
                <p>Découvrez mon parcours et ma vision du développement web.</p>
            </div>
        </div>
    </div>
</section>

<section class="about-section" style="padding-top:0;">
    <div class="container">
        <div class="row g-5 about-page-grid">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="about-page-portrait">
                    <img src="{{ asset('images/amadou.png') }}"
                         alt="Photo d'Amadou Tangara"
                         width="768"
                         height="1024"
                         loading="lazy"
                         decoding="async">
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="about-text about-page-copy">
                    <p style="font-size:1.2rem;margin-bottom:30px;">
                        <strong>Amadou Tangara</strong> est un développeur Full Stack spécialisé en
                        <strong>PHP, Laravel et MySQL</strong> avec plus de <strong>4 ans d'expérience</strong>
                        dans la conception d'applications web robustes et évolutives.
                    </p>
                    <p>
                        J'ai une forte capacité à comprendre les besoins métiers et à transformer des idées en
                        solutions numériques efficaces dans les domaines de l'<strong>éducation</strong>, la
                        <strong>santé</strong>, le <strong>commerce</strong> et la <strong>gestion</strong>.
                    </p>
                    <p>
                        Ma philosophie : <strong>"Code propre, solutions durables et impact positif"</strong>.
                    </p>
                    <div class="mt-4">
                        <a href="{{ asset('cv/CV_Amadou_Tangara_Style_Francais.pdf') }}"
                           class="btn btn-success"
                           target="_blank"
                           download
                           style="background:linear-gradient(135deg,#28a745,#20c997);border:none;border-radius:50px;padding:14px 40px;font-weight:600;transition:all 0.3s ease;box-shadow:0 10px 30px rgba(40,167,69,0.3);color:#fff;text-decoration:none;display:inline-flex;align-items:center;gap:10px;">
                            <i class="fas fa-file-pdf me-2"></i>Télécharger mon CV
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
