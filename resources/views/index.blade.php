<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DermaCheck - Tú Dermatólogo Virtual</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://w3.org' viewBox='0 0 50 52'%3E%3Cpath fill='%23FF2D20' d='M49.6 11.5c.2.3.3.7.3 1.1v19.2c0 .7-.4 1.4-1 1.7l-16.8 9.7v.1l-.2.1c-.4.2-.8.3-1.2.3-.4 0-.8-.1-1.2-.3l-.2-.1v-.1L12.5 33.5c-.6-.4-1-1-1-1.7V13.8l-7.6 4.4v17.9l15.8 9.1c.6.4 1 1 1 1.7s-.4 1.4-1 1.7c-.3.2-.7.3-1 .3-.3 0-.7-.1-1-.3L1 39c-.6-.4-1-1-1-1.7V17.1c0-.7.4-1.4 1-1.7L17.8 5.7c.6-.4 1.4-.4 2 0l8.7 5c.6.4 1 1 1 1.7v17.9l7.6-4.4V8c0-.7.4-1.4 1-1.7l8.7-5c.6-.4 1.4-.4 2 0l.8.2z'/%3E%3C/svg%3E">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&family=Roboto:wght@400;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid py-2 border-bottom d-none d-lg-block">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-lg-start mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-decoration-none text-body pe-3" href="#!"><i class="bi bi-telephone me-2"></i>+57
                            300 000 0000</a>
                        <span class="text-body">|</span>
                        <a class="text-decoration-none text-body px-3" href="#!"><i
                                class="bi bi-envelope me-2"></i>dermacheck@gmail.com</a>
                    </div>
                </div>
                <div class="col-md-6 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-body px-2" href="#!">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a class="text-body px-2" href="#!">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a class="text-body px-2" href="#!">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a class="text-body px-2" href="#!">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a class="text-body ps-2" href="#!">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid sticky-top bg-white shadow-sm">
        <div class="container">
            <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0">
                <a href="index" class="navbar-brand">
                    <h1 class="m-0 text-uppercase text-primary"><i class="fa fa-clinic-medical me-2"></i>DermaCheck</h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="index" class="nav-item nav-link active">Inicio</a>
                        <a href="about" class="nav-item nav-link">Blog</a>
                        <a href="service" class="nav-item nav-link">Servicios</a>
                        <a href="price" class="nav-item nav-link">Productos</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Nosotros</a>
                            <div class="dropdown-menu m-0">
                                <a href="blog" class="dropdown-item">Ultimas noticias</a>
                                <a href="detail" class="dropdown-item">Cuida tu piel</a>
                                <a href="team" class="dropdown-item">Nuestro Equipo</a>
                                <a href="testimonial" class="dropdown-item">Comentarios</a>
                                <a href="appointment" class="dropdown-item">Agende una Cita</a>
                                <a href="search" class="dropdown-item">Consulte por un especialista </a>
                            </div>
                        </div>
                        <a href="contact" class="nav-item nav-link">Contacto</a>
                        <a href="login" class="nav-item nav-link">Iniciar sesión</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->


    <!-- Hero Start -->
    <div class="container-fluid bg-primary py-5 mb-5 hero-header">
        <div class="container py-5">
            <div class="row justify-content-start">
                <div class="col-lg-8 text-center text-lg-start">
                    <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5"
                        style="border-color: rgba(256, 256, 256, .3) !important;">Bienvenidos a DermaCheck </h5>
                    <h1 class="display-1 text-white mb-md-4">La mejor solución a tu problema dermatológico</h1>
                    <div class="pt-2">
                        <a href="#!" class="btn btn-outline-light rounded-pill py-md-3 px-md-5 mx-2">Análisis</a>
                        <a href="#cita" class="btn btn-outline-light rounded-pill py-md-3 px-md-5 mx-2">Cita</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->


    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-5 mb-5 mb-lg-0" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded" src="img/about.jpg"
                            style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="mb-4">
                        <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Sobre nosotros
                        </h5>
                        <h1 class="display-4">La mejor atención dermatológica para usted y su familia</h1>
                    </div>
                    <p>Tu aliado inteligente para el cuidado de tu piel. Aquí encontrarás herramientas y recursos que te
                        ayudarán a conocer tu piel, recibir orientación y tomar decisiones informadas.</p>
                    <div class="row g-3 pt-3">
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-user-md text-primary mb-3"></i>
                                <h6 class="mb-0">Dermatólogo<small class="d-block text-primary">Calificado</small></h6>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-plus-square text-primary mb-3"></i>
                                <h6 class="mb-0">Cita<small class="d-block text-primary">Servicios</small></h6>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-microscope text-primary mb-3"></i>
                                <h6 class="mb-0">Análisis<small class="d-block text-primary">Precisos</small></h6>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-shopping-cart text-primary mb-3"></i>
                                <h6 class="mb-0">Adquirir<small class="d-block text-primary">Productos</small></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Services Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Servicios</h5>
                <h1 class="display-4"> Excelentes servicios dermatológicos </h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <div
                        class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-search text-white"></i>
                        </div>
                        <h4 class="mb-3"> Análisis de piel</h4>
                        <p class="m-0">Realiza un cuestionario y recibe una orientación inicial sobre las
                            características de tu piel.</p>
                        <a class="btn btn-lg btn-primary rounded-pill" href="#!">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div
                        class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-book-open text-white"></i>
                        </div>
                        <h4 class="mb-3">Mi perfil clínico</h4>
                        <p class="m-0">Completa y actualiza tu infomación personal, antecedentes y características de tu
                            piel para obtener una orientación más personalizada.</p>
                        <a class="btn btn-lg btn-primary rounded-pill" href="#!">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div
                        class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-exclamation text-white"></i>
                        </div>
                        <h4 class="mb-3">Educación y señales de alerta</h4>
                        <p class="m-0">Aprende sobre cuidados de la piel, prevención y conoce señales que requieren
                            atención profesional.</p>
                        <a class="btn btn-lg btn-primary rounded-pill" href="#!">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div
                        class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-pills  text-white"></i>
                        </div>
                        <h4 class="mb-3">Productos</h4>
                        <p class="m-0">Descubre productos que se ajustan a las necesidades de tu piel, con base en la
                            información de tu perfil y análisis.</p>
                        <a class="btn btn-lg btn-primary rounded-pill" href="#!">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div
                        class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-list text-white"></i>
                        </div>
                        <h4 class="mb-3">Historial de análisis</h4>
                        <p class="m-0">Consulta tus análisis anteriores, resultados y recomendaciones para hacer
                            seguimiento a tu proceso de cuidado.</p>
                        <a class="btn btn-lg btn-primary rounded-pill" href="#!">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div
                        class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-bell text-white"></i>
                        </div>
                        <h4 class="mb-3">Notificaciones</h4>
                        <p class="m-0">Mantente al día con recordatorios, recomendaciones y actualizaciones importantes
                            sobre tu piel. </p>
                        <a class="btn btn-lg btn-primary rounded-pill" href="#!">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Services End -->


    <!-- Appointment Start -->
    <div class="container-fluid bg-primary my-5 py-5" id="cita" style="scroll-margin-top: 90px;">
        <div class="container py-5">
            <div class="row gx-5">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="mb-4">
                        <h5 class="d-inline-block text-white text-uppercase border-bottom border-5">ANÁLISIS DE PIEL
                        </h5>
                        <h1 class="display-4">Agenda tu cita dermatológica</h1>
                    </div>
                    <p class="text-white mb-5">Con Dermacheck puedes agendar una cita virtual o presencial para evaluar
                        el estado de tu piel. En la consulta virtual podrás realizar un análisis y recibir
                        recomendaciones
                        de productos. Si necesitas una valoración presencial, podrás ser atendido por un dermatólogo y
                        realizar los exámenes necesarios según tu caso.</p>
                    <a class="btn btn-dark rounded-pill py-3 px-5 me-3" href="#!">Agendar cita</a>
                    <a class="btn btn-outline-dark rounded-pill py-3 px-5" href="#!">Conocer Dermacheck</a>
                </div>
                <div class="col-lg-6">
                    <div class="bg-white text-center rounded p-5">
                                                <h1 class="mb-4">Agenda tu cita</h1>

                        @if (session('cita_ok'))
                            <div class="alert alert-success" style="font-size: 0.95rem; margin-bottom: 15px;">
                                <i class="bi bi-check-circle-fill me-2"></i>{{ session('cita_ok') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger" style="font-size: 0.9rem; margin-bottom: 15px;">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        @auth
                            <form method="POST" action="/api/citas">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-12 col-sm-6">
                                        <select name="tipo_consulta" class="form-select bg-light border-0" style="height: 55px;" required>
                                            <option value="" selected disabled>Tipo de consulta</option>
                                            <option value="Consulta virtual">Consulta virtual</option>
                                            <option value="Consulta presencial">Consulta presencial</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <select name="dermatologist_id" class="form-select bg-light border-0" style="height: 55px;" required>
                                            <option value="" selected disabled>Selecciona dermatólogo</option>
                                            <option value="1">Dr. Juan Martínez</option>
                                            <option value="1">Dra. Laura Rodríguez</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <input type="text" name="nombre" class="form-control bg-light border-0" placeholder="Nombre completo"
                                            value="{{ Auth::user()->first_name . ' ' . Auth::user()->last_name }}"
                                            style="height: 55px;" required>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <input type="email" name="email" class="form-control bg-light border-0"
                                            value="{{ Auth::user()->email }}"
                                            placeholder="Correo electrónico" style="height: 55px;" required>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <input type="date" name="appointment_date" class="form-control bg-light border-0"
                                            style="height: 55px;" required>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <input type="time" name="appointment_time" class="form-control bg-light border-0"
                                            style="height: 55px;" required>
                                    </div>
                                    <div class="col-12">
                                        <button class="btn btn-primary w-100 py-3" type="submit">Agendar cita</button>
                                    </div>
                                </div>
                            </form>
                        @else
                            <div class="p-4 bg-light rounded">
                                <h5 class="mb-2">Inicia sesión para agendar tu cita</h5>
                                <p class="text-muted mb-4">Para reservar tu cita dermatológica y guardarla en tu historial, debes ingresar con tu cuenta o registrarte.</p>
                                <a href="/login" class="btn btn-primary rounded-pill px-4 py-2 me-2">Iniciar sesión</a>
                                <a href="/register" class="btn btn-outline-primary rounded-pill px-4 py-2">Registrarse</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Appointment End -->


    <!-- Pricing Plan Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">SERVICIOS DERMATOLÓGICOS
                </h5>
                <h1 class="display-4">Soluciones para el cuidado de tu piel</h1>
            </div>
            <div class="owl-carousel price-carousel position-relative" style="padding: 0 45px 45px 45px;">
                <div class="bg-light rounded text-center">
                    <div class="position-relative">
                        <img class="img-fluid rounded-top" src="img/about.jpg" alt="">
                        <div class="position-absolute w-100 h-100 top-50 start-50 translate-middle rounded-top d-flex flex-column align-items-center justify-content-center"
                            style="background: rgba(29, 42, 77, .8);">
                            <h3 class="text-white">Consulta Virtual</h3>
                            <h1 class="display-4 text-white mb-0">
                                <small class="align-top fw-normal"
                                    style="font-size: 22px; line-height: 45px;">Análisis</small><small
                                    class="align-bottom fw-normal" style="font-size: 16px; line-height: 40px;">/
                                    Personalizado</small>
                            </h1>
                        </div>
                    </div>
                    <div class="text-center py-5">
                        <p>Análisis del estado de la piel</p>
                        <p>Valoración virtual</p>
                        <p>Recomendación de productos</p>
                        <p>Orientación dermatológica</p>
                        <a href="#!" class="btn btn-primary rounded-pill py-3 px-5 my-2">Agendar cita</a>
                    </div>
                </div>
                <div class="bg-light rounded text-center">
                    <div class="position-relative">
                        <img class="img-fluid rounded-top" src="img/about.jpg" alt="">
                        <div class="position-absolute w-100 h-100 top-50 start-50 translate-middle rounded-top d-flex flex-column align-items-center justify-content-center"
                            style="background: rgba(29, 42, 77, .8);">
                            <h3 class="text-white">Consulta Presencial</h3>
                            <h1 class="display-4 text-white mb-0">
                                <small class="align-top fw-normal"
                                    style="font-size: 22px; line-height: 45px;">Valoración</small><small
                                    class="align-bottom fw-normal" style="font-size: 16px; line-height: 40px;">/
                                    Especializada</small>
                            </h1>
                        </div>
                    </div>
                    <div class="text-center py-5">
                        <p>Evaluación presencial de la piel</p>
                        <p>Valoración por dermatólogo </p>
                        <p>Solicitud de exámenes cuando sean necesarios</p>
                        <p>Formulación de medicamentos</p>
                        <a href="#!" class="btn btn-primary rounded-pill py-3 px-5 my-2">Agendar cita</a>
                    </div>
                </div>
                <div class="bg-light rounded text-center">
                    <div class="position-relative">
                        <img class="img-fluid rounded-top" src="img/about.jpg" alt="">
                        <div class="position-absolute w-100 h-100 top-50 start-50 translate-middle rounded-top d-flex flex-column align-items-center justify-content-center"
                            style="background: rgba(29, 42, 77, .8);">
                            <h3 class="text-white">Tienda Dermacheck</h3>
                            <h1 class="display-4 text-white mb-0">
                                <small class="align-top fw-normal" style="font-size: 22px; line-height: 45px;">Productos
                                </small><small class="align-bottom fw-normal"
                                    style="font-size: 16px; line-height: 40px;">/
                                    para tu cuidado</small>
                            </h1>
                        </div>
                    </div>
                    <div class="text-center py-5">
                        <p>Productos recomendados</p>
                        <p>Compra desde la plataforma</p>
                        <p>Productos según tu análisis</p>
                        <p>Medicamentos formulados</p>
                        <a href="#!" class="btn btn-primary rounded-pill py-3 px-5 my-2">Ver tienda</a>
                    </div>
                </div>
                <div class="bg-light rounded text-center">
                    <div class="position-relative">
                        <img class="img-fluid rounded-top" src="img/about.jpg" alt="">
                        <div class="position-absolute w-100 h-100 top-50 start-50 translate-middle rounded-top d-flex flex-column align-items-center justify-content-center"
                            style="background: rgba(29, 42, 77, .8);">
                            <h3 class="text-white">Seguimiento Dermatológico</h3>
                            <h1 class="display-4 text-white mb-0">
                                <small class="align-top fw-normal"
                                    style="font-size: 22px; line-height: 45px;">Acompañamiento </small><small
                                    class="align-bottom fw-normal" style="font-size: 16px; line-height: 40px;">/
                                    continuo</small>
                            </h1>
                        </div>
                    </div>
                    <div class="text-center py-5">
                        <p>Seguimiento del estado de la piel</p>
                        <p>Control de recomendaciones</p>
                        <p>Historial de consultas</p>
                        <p>Seguimiento de tratamientos</p>
                        <a href="#!" class="btn btn-primary rounded-pill py-3 px-5 my-2">Ver seguimiento</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Pricing Plan End -->


    <!-- Team Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">NUESTROS DERMATÓLOGOS</h5>
                <h1 class="display-4">Dermatólogos especializados</h1>
            </div>
            <div class="owl-carousel team-carousel position-relative">
                <div class="team-item">
                    <div class="row g-0 bg-light rounded overflow-hidden">
                        <div class="col-12 col-sm-5 h-100">
                            <img class="img-fluid h-100" src="img/team-1.jpg" style="object-fit: cover;">
                        </div>
                        <div class="col-12 col-sm-7 h-100 d-flex flex-column">
                            <div class="mt-auto p-4">
                                <h3>Dr. Juan Martínez</h3>
                                <h6 class="fw-normal fst-italic text-primary mb-4">Dermatólogo clínico</h6>
                                <p class="m-0">Médico especialista en Dermatología, enfocado en la valoración,
                                    diagnóstico y tratamiento de enfermedades de la piel.</p>
                            </div>
                            <div class="d-flex mt-auto border-top p-4">
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-3" href="#!"><i
                                        class="fab fa-twitter"></i></a>
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-3" href="#!"><i
                                        class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle" href="#!"><i
                                        class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="team-item">
                    <div class="row g-0 bg-light rounded overflow-hidden">
                        <div class="col-12 col-sm-5 h-100">
                            <img class="img-fluid h-100" src="img/team-3.jpg" style="object-fit: cover;">
                        </div>
                        <div class="col-12 col-sm-7 h-100 d-flex flex-column">
                            <div class="mt-auto p-4">
                                <h3> Dra. Laura Rodríguez</h3>
                                <h6 class="fw-normal fst-italic text-primary mb-4">Dermatóloga clínica y estética</h6>
                                <p class="m-0">Médica especialista en Dermatología, orientada al cuidado integral
                                    de la piel y al manejo de diferentes condiciones dermatológicas.</p>
                            </div>
                            <div class="d-flex mt-auto border-top p-4">
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-3" href="#!"><i
                                        class="fab fa-twitter"></i></a>
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-3" href="#!"><i
                                        class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle" href="#!"><i
                                        class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->


    <!-- Search Start -->
    <div class="container-fluid bg-primary my-5 py-5">
        <div class="container py-5">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-white text-uppercase border-bottom border-5">DERMATOLOGÍA</h5>
                <h1 class="display-4 mb-4">Encuentra un dermatólogo</h1>
                <h5 class="text-white fw-normal">Consulta profesionales especializados
                    en dermatología y encuentra la opción adecuada para tus necesidades de cuidado de la piel</h5>
            </div>
            <div class="mx-auto" style="width: 100%; max-width: 600px;">
                <div class="input-group">
                    <select class="form-select border-primary w-25" style="height: 60px;">
                        <option selected>Especialidad</option>
                        <option value="1">Dermatología clínica</option>
                        <option value="2"> Dermatología estética</option>
                        <option value="3">Dermatología pediátrica</option>
                    </select>
                    <input type="text" class="form-control border-primary w-50"
                        placeholder=" Buscar por nombre o especialidad">
                    <button class="btn btn-dark border-0 w-25">Buscar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Search End -->


    <!-- Testimonial Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Comentarios</h5>
                <h1 class="display-4">Pacientes opinan sobre nuestros servicios</h1>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="owl-carousel testimonial-carousel">
                        <div class="testimonial-item text-center">
                            <div class="position-relative mb-5">
                                <img class="img-fluid rounded-circle mx-auto" src="img/testimonial-1.jpg" alt="">
                                <div class="position-absolute top-100 start-50 translate-middle d-flex align-items-center justify-content-center bg-white rounded-circle"
                                    style="width: 60px; height: 60px;">
                                    <i class="fa fa-quote-left fa-2x text-primary"></i>
                                </div>
                            </div>
                            <p class="fs-4 fw-normal"> “No sabía qué productos elegir para mi tipo de piel. Con
                                Dermacheck pude identificar mejor sus características y conocer opciones que se
                                ajustaban a mis necesidades.”</p>
                            <hr class="w-25 mx-auto">
                            <h3>Valentina Gómez</h3>
                            <h6 class="fw-normal text-primary mb-3">Estudiante</h6>
                        </div>
                        <div class="testimonial-item text-center">
                            <div class="position-relative mb-5">
                                <img class="img-fluid rounded-circle mx-auto" src="img/testimonial-1.jpg" alt="">
                                <div class="position-absolute top-100 start-50 translate-middle d-flex align-items-center justify-content-center bg-white rounded-circle"
                                    style="width: 60px; height: 60px;">
                                    <i class="fa fa-quote-left fa-2x text-primary"></i>
                                </div>
                            </div>
                            <p class="fs-4 fw-normal"> “Antes de comprar un producto tenía dudas sobre sus ingredientes
                                y si era adecuado para mi piel. La información de Dermacheck me ayudó a tomar una
                                decisión más informada.”
                            </p>
                            <hr class="w-25 mx-auto">
                            <h3>Julian Martínez</h3>
                            <h6 class="fw-normal text-primary mb-3">Ingeniero</h6>
                        </div>
                        <div class="testimonial-item text-center">
                            <div class="position-relative mb-5">
                                <img class="img-fluid rounded-circle mx-auto" src="img/testimonial-1.jpg" alt="">
                                <div class="position-absolute top-100 start-50 translate-middle d-flex align-items-center justify-content-center bg-white rounded-circle"
                                    style="width: 60px; height: 60px;">
                                    <i class="fa fa-quote-left fa-2x text-primary"></i>
                                </div>
                            </div>
                            <p class="fs-4 fw-normal">“Lo que más me gustó fue poder consultar diferentes productos en
                                un solo lugar y recibir recomendaciones según las características de mi piel.”</rem
                                    lorem magna ut et, nonumy et labore et tempor diam tempor erat. Erat dolor rebum sit
                                    p>
                                <hr class="w-25 mx-auto">
                            <h3>Camila Rodríguez</h3>
                            <h6 class="fw-normal text-primary mb-3">Diseñadora</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->


    <!-- Blog Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Blog</h5>
                <h1 class="display-4">Nuestros últimos artículos sobre el cuidado de la piel</h1>
            </div>
            <div class="row g-5">
                <div class="col-xl-4 col-lg-6">
                    <div class="bg-light rounded overflow-hidden">
                        <img class="img-fluid w-100" src="img/blog-4.jpg" alt="">
                        <div class="p-4">
                            <a class="h3 d-block mb-3" href="#!">¿Cómo identificar tu tipo de piel?</a>
                            <p class="m-0">Conocer tu tipo de piel es importante para elegir productos
                                adecuados y establecer una rutina de cuidado según sus características y necesidades.
                            </p>
                        </div>
                        <div class="d-flex justify-content-between border-top p-4">
                            <div class="d-flex align-items-center">
                                <img class="rounded-circle me-2" src="img/user.jpg" width="25" height="25" alt="">
                                <small>DermaCheck</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <small class="ms-3"><i class="far fa-eye text-primary me-1"></i>12345</small>
                                <small class="ms-3"><i class="far fa-comment text-primary me-1"></i>123</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6">
                    <div class="bg-light rounded overflow-hidden">
                        <img class="img-fluid w-100" src="img/blog-2.jpg" alt="">
                        <div class="p-4">
                            <a class="h3 d-block mb-3" href="#!">La importancia del protector solar</a>
                            <p class="m-0">El uso diario de protector solar ayuda a proteger la piel frente
                                a la radiación solar y forma parte de una rutina adecuada de cuidado dermatológico.</p>
                        </div>
                        <div class="d-flex justify-content-between border-top p-4">
                            <div class="d-flex align-items-center">
                                <img class="rounded-circle me-2" src="img/user.jpg" width="25" height="25" alt="">
                                <small>DermaCheck</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <small class="ms-3"><i class="far fa-eye text-primary me-1"></i>12345</small>
                                <small class="ms-3"><i class="far fa-comment text-primary me-1"></i>123</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6">
                    <div class="bg-light rounded overflow-hidden">
                        <img class="img-fluid w-100" src="img/blog-3.jpg" alt="">
                        <div class="p-4">
                            <a class="h3 d-block mb-3" href="#!">¿Cómo elegir productos para tu piel?</a>
                            <p class="m-0">Conoce qué aspectos debes tener en cuenta al seleccionar productos
                                y cómo DermaCheck puede ayudarte a encontrar opciones según las características de tu
                                piel.</p>
                        </div>
                        <div class="d-flex justify-content-between border-top p-4">
                            <div class="d-flex align-items-center">
                                <img class="rounded-circle me-2" src="img/user.jpg" width="25" height="25" alt="">
                                <small>DermaCheck</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <small class="ms-3"><i class="far fa-eye text-primary me-1"></i>12345</small>
                                <small class="ms-3"><i class="far fa-comment text-primary me-1"></i>123</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Blog End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light mt-5 py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">
                        CONTACTO</h4>
                    <p class="mb-4">¿Tienes preguntas sobre DermaCheck? Estamos aquí para ayudarte a conocer mejor
                        nuestra plataforma y sus funciones.
                    </p>
                    <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3"></i> Puente Aranda, Bogotá D.C.,
                        Colombia</p>
                    <p class="mb-2"><i class="fa fa-envelope text-primary me-3"></i>dermacheck@gmail.com</p>
                    <p class="mb-0"><i class="fa fa-phone-alt text-primary me-3"></i>+57 300 000 0000</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">
                        ENLACES RÁPIDOS</h4>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-light mb-2" href="#!"><i class="fa fa-angle-right me-2"></i>Inicio</a>
                        <a class="text-light mb-2" href="#!"><i class="fa fa-angle-right me-2"></i>Nosotros</a>
                        <a class="text-light mb-2" href="#!"><i class="fa fa-angle-right me-2"></i>Servicios</a>
                        <a class="text-light mb-2" href="#!"><i class="fa fa-angle-right me-2"></i>Productos</a>
                        <a class="text-light mb-2" href="#!"><i class="fa fa-angle-right me-2"></i>Blog</a>
                        <a class="text-light" href="#!"><i class="fa fa-angle-right me-2"></i>Contacto</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">
                        Enlaces Populares</h4>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-light mb-2" href="#!"><i class="fa fa-angle-right me-2"></i>Análisis de piel</a>
                        <a class="text-light mb-2" href="#!"><i class="fa fa-angle-right me-2"></i>Recomendaciones</a>
                        <a class="text-light mb-2" href="#!"><i class="fa fa-angle-right me-2"></i>Productos</a>
                        <a class="text-light mb-2" href="#!"><i class="fa fa-angle-right me-2"></i>Orientación
                            especializada</a>
                        <a class="text-light mb-2" href="#!"><i class="fa fa-angle-right me-2"></i>Preguntas
                            frecuentes</a>
                        <a class="text-light" href="#!"><i class="fa fa-angle-right me-2"></i>Contacto</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">
                        Boletín</h4>
                    <form action="">
                        <div class="input-group">
                            <input type="text" class="form-control p-3 border-0" placeholder="Correo electrónico">
                            <button class="btn btn-primary">Suscribirme</button>
                        </div>
                    </form>
                    <h6 class="text-primary text-uppercase mt-4 mb-3">Síguenos</h6>
                    <div class="d-flex">
                        <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="#!"><i
                                class="fab fa-twitter"></i></a>
                        <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="#!"><i
                                class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="#!"><i
                                class="fab fa-linkedin-in"></i></a>
                        <a class="btn btn-lg btn-primary btn-lg-square rounded-circle" href="#!"><i
                                class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-light border-top border-secondary py-4">
        <div class="container">
            <div class="row g-5">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-md-0">&copy; <a class="text-primary" href="#!">2026 DermaCheck.</a>. Todos los derechos
                        reservados.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">DermaCheck — <a class="text-primary" href="https://htmlcodex.com"
                            target="_blank">HTML Proyecto de software </a>. para el cuidado personalizado <a
                            href="https://themewagon.com" target="_blank">de la piel.</a>.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#!" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>