<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>e-SNC</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Inter:slnt,wght@-10..0,100..900&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="{{ asset('lib/animate/animate.min.css') }}"/>
    <link href="{{ asset('lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar & Hero Start -->
    <div class="container-fluid nav-bar px-0 px-lg-4 py-lg-0">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light"> 
                <a href="{{ url('/') }}" class="navbar-brand p-0">
                    <!-- <h1 class="text-primary mb-0"><i class="fab fa-slack me-2"></i> E-SNC</h1> -->
                    <img src="{{ asset('img/logo.png') }}" alt="Logo"> 
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav mx-0 mx-lg-auto">
    <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
    <a href="{{ route('about') }}" class="nav-item nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
    <a href="{{ route('services') }}" class="nav-item nav-link {{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
    <div class="nav-item dropdown">
        <a href="#" class="nav-link" data-bs-toggle="dropdown">
            <span class="dropdown-toggle">Pages</span>
        </a>
        <div class="dropdown-menu">
            <a href="{{ route('faq') }}" class="dropdown-item {{ request()->routeIs('faq') ? 'active' : '' }}">FAQs</a>
        </div>
    </div>
</div>

                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar & Hero End -->

    <!-- Carousel Start -->
    <div class="header-carousel owl-carousel">
        <div class="header-carousel-item ">
            <div class="carousel-caption">
                <div class="container">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-7 animated fadeInLeft">
                            <div class="text-sm-center text-md-start">
                                <h2 class="text-white text-uppercase fw-bold mb-4">Bienvenue sur la plateforme SNC</h2>
                                <h1 class="display-1 text-white mb-4">Participez à nos événements en toute simplicité</h1>
                                <p class="mb-5 fs-5">Découvrez nos stands, colloques, plateaux OFF et accréditations pour exposants, participants et médias. Soumettez votre candidature ou réservez votre espace dès maintenant et profitez d’un événement organisé, attractif et fonctionnel.</p>
                            </div>
                        </div>
                        <div class="col-lg-5 animated fadeInRight">
                            <div class="calrousel-img" style="object-fit: cover;">
                                <img src="{{ asset('img/carousel-2.png') }}" class="img-fluid w-100" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-carousel-item ">
            <div class="carousel-caption">
                <div class="container">
                    <div class="row gy-4 gy-lg-0 gx-0 gx-lg-5 align-items-center">
                        <div class="col-lg-5 animated fadeInLeft">
                            <div class="calrousel-img">
                                <img src="{{ asset('img/carousel-2.png') }}" class="img-fluid w-100" alt="">
                            </div>
                        </div>
                        <div class="col-lg-7 animated fadeInRight">
                            <div class="text-sm-center text-md-start">
                                <h2 class="text-white text-uppercase fw-bold mb-4">Bienvenue sur la plateforme SNC</h2>
                                <h1 class="display-1 text-white mb-4">Participez à nos événements en toute simplicité</h1>
                                <p class="mb-5 fs-5">Découvrez nos stands, colloques, plateaux OFF et accréditations pour exposants, participants et médias. Soumettez votre candidature ou réservez votre espace dès maintenant et profitez d’un événement organisé, attractif et fonctionnel.</p>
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

    <!-- Footer Start -->
    <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-xl-9">
                    <div class="mb-5">
                        <div class="row g-4">
                            <div class="col-md-6 col-lg-6 col-xl-5">
                                <div class="footer-item">
                                    <a href="{{ url('/') }}" class="p-0">
                                        <h3 class="text-white"><i class="fab fa-slack me-3"></i> SNC</h3>
                                    </a>
                                    <p class="text-white mb-4">SNC est votre plateforme pour participer aux événements, réserver des stands, soumettre vos candidatures aux plateaux OFF, accéder aux colloques et obtenir vos accréditations facilement et rapidement.</p>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-xl-3">
                                <div class="footer-item">
                                    <h4 class="text-white mb-4">Liens Utiles</h4>
                                    <a href="{{ url('/about') }}"><i class="fas fa-angle-right me-2"></i> À propos</a>
                                    <a href="{{ url('/services') }}"><i class="fas fa-angle-right me-2"></i> Services</a>
                                    <a href="{{ url('/faq') }}"><i class="fas fa-angle-right me-2"></i> FAQ</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 text-center text-md-end mb-md-0">
                    <span class="text-body"><a href="#" class="border-bottom text-white"><i class="fas fa-copyright text-light me-2"></i>E-SNC 2026</a>, All right reserved.</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>   

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('lib/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
