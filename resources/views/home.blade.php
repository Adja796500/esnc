@extends('layouts.app')

@section('title', 'HOME - E-SNC')

@section('content')



<!-- Carousel Start -->
<div class="header-carousel owl-carousel">

    <div class="header-carousel-item">
        <div class="carousel-caption">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7 animated fadeInLeft">
                        <div class="text-sm-center text-md-start">
                            <h2 class="text-white text-uppercase fw-bold mb-4">
                                Bienvenue sur la plateforme SNC
                            </h2>
                            <h1 class="display-1 text-white mb-4">
                                Participez à nos événements en toute simplicité
                            </h1>
                            <p class="mb-5 fs-5 text-white">
                                Découvrez nos stands, colloques, plateaux OFF et accréditations pour exposants,
                                participants et médias.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-5 animated fadeInRight">
                        <img src="{{ asset('img/carousel-2.png') }}" class="img-fluid w-100" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="header-carousel-item">
        <div class="carousel-caption">
            <div class="container">
                <div class="row gy-4 gx-lg-5 align-items-center">
                    <div class="col-lg-5 animated fadeInLeft">
                        <img src="{{ asset('img/carousel-2.png') }}" class="img-fluid w-100" alt="">
                    </div>
                    <div class="col-lg-7 animated fadeInRight">
                        <div class="text-sm-center text-md-start">
                            <h2 class="text-white text-uppercase fw-bold mb-4">
                                Bienvenue sur la plateforme SNC
                            </h2>
                            <h1 class="display-1 text-white mb-4">
                                Participez à nos événements en toute simplicité
                            </h1>
                            <p class="mb-5 fs-5 text-white">
                                Une plateforme organisée, attractive et fonctionnelle.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- Carousel End -->

<!-- Service Start -->
<div class="container-fluid service py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" style="max-width: 800px;">
            <h1>Nos Services</h1>
            <h6 class="display-4 mb-4">Des services adaptés à vos besoins</h6>
            <p>
                La plateforme SNC vous propose la location de stands, l’accès aux plateaux OFF,
                la participation aux colloques et la gestion des accréditations.
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            <!-- Service 1 -->
            <div class="col-md-6 col-lg-3 wow fadeInUp">
                <div class="service-item">
                    <img src="{{ asset('img/blog-1.png') }}" class="img-fluid rounded-top w-100" alt="">
                    <div class="service-content p-4">
                        <h4>LOCATION STAND</h4>
                        <p>
                            Un espace professionnel pour exposants lors des événements SNC.
                        </p>
                        <a class="btn btn-primary rounded-pill" href="#">
                            Soumettre votre demande
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col-md-6 col-lg-3 wow fadeInUp">
                <div class="service-item">
                    <img src="{{ asset('img/blog-2.png') }}" class="img-fluid rounded-top w-100" alt="">
                    <div class="service-content p-4">
                        <h4>PLATEAUX OFF</h4>
                        <p>
                            Appel à candidatures pour divers secteurs d’activités.
                        </p>
                        <a class="btn btn-primary rounded-pill" href="#">
                            Soumettre votre demande
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col-md-6 col-lg-3 wow fadeInUp">
                <div class="service-item">
                    <img src="{{ asset('img/blog-3.png') }}" class="img-fluid rounded-top w-100" alt="">
                    <div class="service-content p-4">
                        <h4>COLLOQUE</h4>
                        <p>
                            Un espace d’échanges et de partage autour de thématiques clés.
                        </p>
                        <a class="btn btn-primary rounded-pill" href="#">
                            Soumettre votre demande
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="col-md-6 col-lg-3 wow fadeInUp">
                <div class="service-item">
                    <img src="{{ asset('img/blog-4.png') }}" class="img-fluid rounded-top w-100" alt="">
                    <div class="service-content p-4">
                        <h4>ACCREDITATION</h4>
                        <p>
                            Autorisation officielle pour participants et médias.
                        </p>
                        <a class="btn btn-primary rounded-pill" href="{{ route('accreditation.create') }}">
                            Soumettre votre demande
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Service End -->

@endsection
