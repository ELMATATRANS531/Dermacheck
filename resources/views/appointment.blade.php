<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>DermaCheck - Agendar Cita</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://w3.org' viewBox='0 0 50 52'%3E%3Cpath fill='%23FF2D20' d='M49.6 11.5c.2.3.3.7.3 1.1v19.2c0 .7-.4 1.4-1 1.7l-16.8 9.7v.1l-.2.1c-.4.2-.8.3-1.2.3-.4 0-.8-.1-1.2-.3l-.2-.1v-.1L12.5 33.5c-.6-.4-1-1-1-1.7V13.8l-7.6 4.4v17.9l15.8 9.1c.6.4 1 1 1 1.7s-.4 1.4-1 1.7c-.3.2-.7.3-1 .3-.3 0-.7-.1-1-.3L1 39c-.6-.4-1-1-1-1.7V17.1c0-.7.4-1.4 1-1.7L17.8 5.7c.6-.4 1.4-.4 2 0l8.7 5c.6.4 1 1 1 1.7v17.9l7.6-4.4V8c0-.7.4-1.4 1-1.7l8.7-5c.6-.4 1.4-.4 2 0l.8.2z'/%3E%3C/svg%3E">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="DermaCheck citas dermatológicas" name="keywords">
    <meta content="Agenda tu cita dermatológica en DermaCheck" name="description">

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
                        <a class="text-body px-2" href="#!"><i class="fab fa-facebook-f"></i></a>
                        <a class="text-body px-2" href="#!"><i class="fab fa-twitter"></i></a>
                        <a class="text-body px-2" href="#!"><i class="fab fa-linkedin-in"></i></a>
                        <a class="text-body px-2" href="#!"><i class="fab fa-instagram"></i></a>
                        <a class="text-body ps-2" href="#!"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container-fluid sticky-top bg-white shadow-sm mb-5">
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
                        <a href="index" class="nav-item nav-link">Inicio</a>
                        <a href="about" class="nav-item nav-link">Nosotros</a>
                        <a href="service" class="nav-item nav-link">Servicios</a>
                        <a href="price" class="nav-item nav-link">Productos</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Blog</a>
                            <div class="dropdown-menu m-0">
                                <a href="blog" class="dropdown-item">Últimas noticias</a>
                                <a href="detail" class="dropdown-item">Cuida tu piel</a>
                                <a href="team" class="dropdown-item">Nuestro Equipo</a>
                                <a href="testimonial" class="dropdown-item">Comentarios</a>
                                <a href="search" class="dropdown-item">Consulte por un especialista</a>
                            </div>
                        </div>
                        <a href="contact" class="nav-item nav-link">Contacto</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Appointment Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="mb-4">
                        <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Cita dermatológica</h5>
                        <h1 class="display-4">Agenda tu cita dermatológica</h1>
                    </div>
                    <p class="mb-5">Agenda una cita con nuestros especialistas en dermatología y recibe orientación
                        profesional para el cuidado de tu piel. Conoce las opciones disponibles y selecciona el servicio
                        que mejor se adapte a tus necesidades dermatológicas.</p>
                    <a class="btn btn-primary rounded-pill py-3 px-5 me-3" href="search">Buscar especialista</a>
                    <a class="btn btn-outline-primary rounded-pill py-3 px-5" href="service">Conocer más</a>
                </div>
                <div class="col-lg-6">
                    <div class="bg-light text-center rounded p-5">
                        <h1 class="mb-4">Agenda tu cita</h1>

                        @if (session('cita_ok'))
                            <div class="alert alert-success" style="font-size: 0.95rem; margin-bottom: 15px;">
                                {{ session('cita_ok') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger" style="font-size: 0.9rem; margin-bottom: 15px;">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="/api/citas">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12 col-sm-6">
                                    <select name="tipo_consulta" class="form-select bg-white border-0" style="height: 55px;" required>
                                        <option value="" disabled selected>Tipo de consulta</option>
                                        <option value="Consulta virtual">Consulta virtual</option>
                                        <option value="Consulta presencial">Consulta presencial</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <select name="dermatologist_id" class="form-select bg-white border-0" style="height: 55px;" required>
                                        <option value="" disabled selected>Seleccione un dermatólogo</option>
                                        <option value="1">Dr. Juan Martínez</option>
                                        <option value="1">Dra. Laura Rodríguez</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="text" name="nombre" class="form-control bg-white border-0" placeholder="Nombre completo"
                                        value="{{ Auth::check() ? Auth::user()->first_name . ' ' . Auth::user()->last_name : old('nombre') }}"
                                        style="height: 55px;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="email" name="email" class="form-control bg-white border-0"
                                        value="{{ Auth::check() ? Auth::user()->email : old('email') }}"
                                        placeholder="Correo electrónico" style="height: 55px;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="date" name="appointment_date" class="form-control bg-white border-0"
                                        style="height: 55px;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="time" name="appointment_time" class="form-control bg-white border-0"
                                        style="height: 55px;" required>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit">Confirmar cita</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Appointment End -->

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light mt-5 py-5">
        <div class="container py-5">
            <div class="row g-5">
                        @if (session('cita_ok'))
                            <div class="alert alert-success" style="font-size: 0.95rem; margin-bottom: 15px;">
                                {{ session('cita_ok') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger" style="font-size: 0.9rem; margin-bottom: 15px;">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="/api/citas">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12 col-sm-6">
                                    <select name="tipo_consulta" class="form-select bg-white border-0" style="height: 55px;" required>
                                        <option value="" disabled selected>Tipo de consulta</option>
                                        <option value="Consulta virtual">Consulta virtual</option>
                                        <option value="Consulta presencial">Consulta presencial</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <select name="dermatologist_id" class="form-select bg-white border-0" style="height: 55px;" required>
                                        <option value="" disabled selected>Seleccione un dermatólogo</option>
                                        <option value="1">Dr. Juan Martínez</option>
                                        <option value="1">Dra. Laura Rodríguez</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="text" name="nombre" class="form-control bg-white border-0" placeholder="Nombre completo"
                                        value="{{ Auth::check() ? Auth::user()->first_name . ' ' . Auth::user()->last_name : old('nombre') }}"
                                        style="height: 55px;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="email" name="email" class="form-control bg-white border-0"
                                        value="{{ Auth::check() ? Auth::user()->email : old('email') }}"
                                        placeholder="Correo electrónico" style="height: 55px;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="date" name="appointment_date" class="form-control bg-white border-0"
                                        style="height: 55px;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="time" name="appointment_time" class="form-control bg-white border-0"
                                        style="height: 55px;" required>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit">Confirmar cita</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid bg-dark text-light mt-5 py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Contáctanos</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3"></i>Bogotá, Colombia</p>
                    <p class="mb-2"><i class="fa fa-envelope text-primary me-3"></i>dermacheck@gmail.com</p>
                    <p class="mb-0"><i class="fa fa-phone-alt text-primary me-3"></i>+57 300 000 0000</p>
                </div>
            </div>
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
