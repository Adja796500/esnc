@extends('layouts.app')

@section('title', 'Nos Services')

@section('content')
    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our Services</h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active text-warning">Service</li>
            </ol>    
        </div>
    </div>
    <!-- Header End -->

    <!-- Service Start -->
    <div class="container-fluid service py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                <h1 class="text">Nos Services</h1>
                <h6 class="display-4 mb-4">Des services adaptés à vos besoins</h6>
                <p class="mb-0">La plateforme SNC vous propose la location de stands, l’accès aux plateaux OFF, la participation aux colloques et la gestion des accréditations. 
                    Profitez d’un accompagnement complet pour participer à nos événements de manière simple et professionnelle.
                </p>
            </div>
            <div class="row g-4 justify-content-center">
                
                <!-- Service 1 -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="service-item">
                        <div class="service-img">
                            <img src="{{ asset('img/blog-1.png') }}" class="img-fluid rounded-top w-100" alt="">
                            <div class="service-icon p-3">
                                <i class="fa fa-users fa-2x"></i>
                            </div>
                        </div>
                        <div class="service-content p-4">
                            <div class="service-content-inner">
                                <a href="#" class="d-inline-block h4 mb-4">LOCATION STAND</a>
                                <p class="mb-4">La location du stand SNC permet aux exposants de disposer d’un espace professionnel et fonctionnel pour participer aux marchés, expositions et événements.</p>
                                <a class="btn btn-primary rounded-pill py-2 px-4" href="#">SOUMETTRE VOTRE DEMANDE</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="service-item">
                        <div class="service-img">
                            <img src="{{ asset('img/blog-2.png') }}" class="img-fluid rounded-top w-100" alt="">
                            <div class="service-icon p-3">
                                <i class="fa fa-hospital fa-2x"></i>
                            </div>
                        </div>
                        <div class="service-content p-4">
                            <div class="service-content-inner">
                                <a href="#" class="d-inline-block h4 mb-4">PLATEAUX OFF</a>
                                <p class="mb-4">Le plateau OFF est un appel à candidatures permettant aux acteurs de différentes catégories d’activités de participer à l’événement.</p>
                                <a class="btn btn-primary rounded-pill py-2 px-4" href="#">SOUMETTRE VOTRE DEMANDE</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="service-item">
                        <div class="service-img">
                            <img src="{{ asset('img/blog-3.png') }}" class="img-fluid rounded-top w-100" alt="">
                            <div class="service-icon p-3">
                                <i class="fa fa-car fa-2x"></i>
                            </div>
                        </div>
                        <div class="service-content p-4">
                            <div class="service-content-inner">
                                <a href="#" class="d-inline-block h4 mb-4">COLLOQUE</a>
                                <p class="mb-4">Le colloque est un espace d’échanges réunissant différents acteurs autour d’un thème précis, permettant de partager des idées, des expériences et des solutions.</p>
                                <a class="btn btn-primary rounded-pill py-2 px-4" href="#">SOUMETTRE VOTRE DEMANDE</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service 4 -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                    <div class="service-item">
                        <div class="service-img">
                            <img src="{{ asset('img/blog-4.png') }}" class="img-fluid rounded-top w-100" alt="">
                            <div class="service-icon p-3">
                                <i class="fa fa-home fa-2x"></i>
                            </div>
                        </div>
                        <div class="service-content p-4">
                            <div class="service-content-inner">
                                <a href="#" class="d-inline-block h4 mb-4">ACCREDITATION</a>
                                <p class="mb-4">L’accréditation permet aux participants, médias et invités officiels d’obtenir une autorisation d’accès à l’événement et à ses différentes activités.</p>
                                <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('accreditation.create') }}">SOUMETTRE VOTRE DEMANDE</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Service End -->
@endsection
