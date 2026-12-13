<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <meta name="description" content="Panel DermaCheck: tienda, carrito, productos y agenda" />
    <meta name="author" content="DermaCheck" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>DermaCheck - Panel</title>
<link rel="icon" type="image/svg+xml" href="<?php echo e(asset('favicon.svg')); ?>">

<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://w3.org' viewBox='0 0 50 52'%3E%3Cpath fill='%23FF2D20' d='M49.6 11.5c.2.3.3.7.3 1.1v19.2c0 .7-.4 1.4-1 1.7l-16.8 9.7v.1l-.2.1c-.4.2-.8.3-1.2.3-.4 0-.8-.1-1.2-.3l-.2-.1v-.1L12.5 33.5c-.6-.4-1-1-1-1.7V13.8l-7.6 4.4v17.9l15.8 9.1c.6.4 1 1 1 1.7s-.4 1.4-1 1.7c-.3.2-.7.3-1 .3-.3 0-.7-.1-1-.3L1 39c-.6-.4-1-1-1-1.7V17.1c0-.7.4-1.4 1-1.7L17.8 5.7c.6-.4 1.4-.4 2 0l8.7 5c.6.4 1 1 1 1.7v17.9l7.6-4.4V8c0-.7.4-1.4 1-1.7l8.7-5c.6-.4 1.4-.4 2 0l.8.2z'/%3E%3C/svg%3E">

    <!-- Fuentes e íconos -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">

    <!-- Hojas de estilo -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/panel.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
</head>

<body>

    <!-- ENCABEZADO -->
    <header class="pn-top">
        <a class="pn-brand" href="index">
            <img src="img/dermacheck-icon.png" alt="" />
            <span>DermaCheck</span>
            <small>Panel</small>
        </a>

        <div class="pn-top-actions">
            <span class="pn-user" id="userName"></span>
            <button type="button" class="pn-logout" id="btnLogout"><i class="fa fa-sign-out-alt" aria-hidden="true"></i> Cerrar sesión</button>
            <button type="button" class="pn-cart-btn" id="btnCartTop" aria-label="Ir al carrito">
                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                <span class="pn-badge" id="cartCount">0</span>
            </button>
        </div>
    </header>

    <!-- PESTAÑAS -->
    <nav class="pn-tabs" role="tablist" aria-label="Secciones del panel">
        <button type="button" role="tab" class="pn-tab" data-tab="dashboard" id="t-dashboard" aria-controls="tab-dashboard">
            <i class="fa fa-chart-pie" aria-hidden="true"></i> Dashboard
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="tienda" id="t-tienda" aria-controls="tab-tienda">
            <i class="fa fa-store" aria-hidden="true"></i> Tienda
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="carrito" id="t-carrito" aria-controls="tab-carrito">
            <i class="fa fa-shopping-cart" aria-hidden="true"></i> Carrito
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="productos" id="t-productos"
            aria-controls="tab-productos">
            <i class="fa fa-box" aria-hidden="true"></i> Gestionar productos
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="agenda" id="t-agenda" aria-controls="tab-agenda">
            <i class="fa fa-calendar-alt" aria-hidden="true"></i> Agenda
        </button>
        <button type="button" role="tab" class="pn-tab" data-tab="respaldo" id="t-respaldo" aria-controls="tab-respaldo">
            <i class="fa fa-database" aria-hidden="true"></i> Respaldo
        </button>
    </nav>

    <main class="pn-main">

        <!-- ================= DASHBOARD ================= -->
        <section class="pn-section" id="tab-dashboard" role="tabpanel" aria-labelledby="t-dashboard" hidden>
            <div class="pn-head">
                <div>
                    <h2>Dashboard</h2>
                    <p>Resumen de la actividad de DermaCheck: citas, pacientes, análisis y ventas.</p>
                </div>
            </div>
            <p class="db-fecha" id="dbFecha"></p>

            <div class="db-kpis">
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-calendar-alt" aria-hidden="true"></i></span>
                    <div><strong id="dbCitas">0</strong><span>Citas en total</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-calendar-day" aria-hidden="true"></i></span>
                    <div><strong id="dbHoy">0</strong><span>Citas para hoy</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-users" aria-hidden="true"></i></span>
                    <div><strong id="dbPacientes">0</strong><span>Pacientes registrados</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-search" aria-hidden="true"></i></span>
                    <div><strong id="dbAnalisis">0</strong><span>Análisis de piel realizados</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-dollar-sign" aria-hidden="true"></i></span>
                    <div><strong id="dbVentas">$ 0</strong><span>Ventas totales</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-box-open" aria-hidden="true"></i></span>
                    <div><strong id="dbStock">0</strong><span>Productos con poco stock</span></div>
                </article>
            </div>

            <div class="db-grid is-2">
                <div class="pn-card-box db-card">
                    <h3>Citas por estado</h3>
                    <div id="dbChartEstado"></div>
                </div>
                <div class="pn-card-box db-card">
                    <h3>Citas de los próximos 7 días</h3>
                    <div id="dbChartSemana"></div>
                </div>
            </div>

            <div class="db-grid is-2">
                <div class="pn-card-box db-card">
                    <h3>Análisis de piel por nivel de riesgo</h3>
                    <div id="dbChartRiesgo"></div>
                </div>
                <div class="pn-card-box db-card">
                    <h3>Productos más vendidos</h3>
                    <div id="dbChartTop"></div>
                </div>
            </div>

            <div class="db-grid">
                <div class="pn-card-box db-card">
                    <h3>Próximas citas</h3>
                    <div id="dbProximas"></div>
                </div>
                <div class="pn-card-box db-card">
                    <h3>Últimas compras</h3>
                    <div id="dbCompras"></div>
                </div>
                <div class="pn-card-box db-card">
                    <h3>Stock bajo</h3>
                    <div id="dbStockLista"></div>
                </div>
            </div>
        </section>


        <!-- ================= TIENDA ================= -->
        <section class="pn-section" id="tab-tienda" role="tabpanel" aria-labelledby="t-tienda" hidden>
            <div class="pn-head">
                <div>
                    <h2>Tienda</h2>
                    <p>Productos para el cuidado de la piel.</p>
                </div>
                <div class="pn-search">
                    <i class="fa fa-search" aria-hidden="true"></i>
                    <input type="search" id="buscarTienda" placeholder="Buscar producto" aria-label="Buscar producto" />
                </div>
            </div>

            <div class="pn-grid" id="gridTienda"></div>
            <p class="pn-empty" id="vacioTienda" hidden>No hay productos que coincidan con tu búsqueda.</p>
        </section>


        <!-- ================= CARRITO ================= -->
        <section class="pn-section" id="tab-carrito" role="tabpanel" aria-labelledby="t-carrito" hidden>
            <div class="pn-head">
                <div>
                    <h2>Carrito de compras</h2>
                    <p id="cartResumenTxt">Revisa tus productos antes de finalizar.</p>
                </div>
            </div>

            <div class="pn-cart" id="cartLayout">
                <div class="pn-card-box">
                    <div id="cartList"></div>
                </div>

                <aside class="pn-card-box pn-summary">
                    <h3>Resumen</h3>
                    <dl>
                        <div><dt>Productos</dt><dd id="cartItems">0</dd></div>
                        <div class="pn-total"><dt>Total</dt><dd id="cartTotal">$ 0</dd></div>
                    </dl>
                    <button type="button" class="pn-btn pn-btn-block" id="btnCheckout">Finalizar compra</button>
                    <button type="button" class="pn-btn pn-btn-ghost pn-btn-block" id="btnVaciarCarrito">Vaciar
                        carrito</button>
                </aside>
            </div>

            <div class="pn-empty-box" id="cartVacio" hidden>
                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                <p>Tu carrito está vacío.</p>
                <button type="button" class="pn-btn" data-go="tienda">Ir a la tienda</button>
            </div>
        </section>


        <!-- ================= GESTIONAR PRODUCTOS ================= -->
        <section class="pn-section" id="tab-productos" role="tabpanel" aria-labelledby="t-productos" hidden>
            <div class="pn-head">
                <div>
                    <h2>Gestionar productos</h2>
                    <p>Crea productos nuevos, sube su imagen y actualiza sus datos.</p>
                </div>
            </div>

            <div class="pn-split">

                <!-- Formulario -->
                <form class="pn-card-box pn-form" id="formProducto" novalidate>
                    <h3 id="formProductoTitulo">Nuevo producto</h3>
                    <input type="hidden" id="prodId" />

                    <label class="pn-label" for="prodNombre">Nombre</label>
                    <input class="pn-input" id="prodNombre" type="text" maxlength="80" placeholder="Ej. Crema hidratante"
                        required />

                    <label class="pn-label" for="prodCategoria">Categoría</label>
                    <select class="pn-input" id="prodCategoria" required>
                        <option value="Limpieza">Limpieza</option>
                        <option value="Hidratación">Hidratación</option>
                        <option value="Protección solar">Protección solar</option>
                        <option value="Tratamientos">Tratamientos</option>
                        <option value="Otros">Otros</option>
                    </select>

                    <div class="pn-two">
                        <div>
                            <label class="pn-label" for="prodPrecio">Precio (COP)</label>
                            <input class="pn-input" id="prodPrecio" type="number" min="0" step="100" placeholder="0"
                                required />
                        </div>
                        <div>
                            <label class="pn-label" for="prodStock">Stock</label>
                            <input class="pn-input" id="prodStock" type="number" min="0" step="1" placeholder="0"
                                required />
                        </div>
                    </div>

                    <label class="pn-label" for="prodDescripcion">Descripción</label>
                    <textarea class="pn-input pn-textarea" id="prodDescripcion" rows="3" maxlength="200"
                        placeholder="Para qué sirve y cómo se usa"></textarea>

                    <span class="pn-label">Imagen</span>
                    <div class="pn-upload">
                        <div class="pn-preview" id="prodPreview" aria-hidden="true">
                            <i class="fa fa-image"></i>
                        </div>
                        <div class="pn-upload-actions">
                            <label class="pn-btn pn-btn-ghost pn-btn-sm" for="prodImagen">
                                <i class="fa fa-upload" aria-hidden="true"></i> Subir imagen
                            </label>
                            <input type="file" id="prodImagen" accept="image/*" class="pn-file" />
                            <button type="button" class="pn-btn pn-btn-ghost pn-btn-sm" id="btnQuitarImg" hidden>
                                Quitar imagen
                            </button>
                        </div>
                    </div>

                    <div class="pn-form-actions">
                        <button type="submit" class="pn-btn" id="btnGuardarProducto">Crear producto</button>
                        <button type="button" class="pn-btn pn-btn-ghost" id="btnCancelarEdicion" hidden>Cancelar</button>
                    </div>
                </form>

                <!-- Listado -->
                <div class="pn-card-box pn-table-box">
                    <div class="pn-table-wrap">
                        <table class="pn-table">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th><span class="pn-sr">Acciones</span></th>
                                </tr>
                            </thead>
                            <tbody id="tablaProductos"></tbody>
                        </table>
                    </div>
                    <p class="pn-empty" id="vacioProductos" hidden>Aún no tienes productos. Crea el primero con el
                        formulario.</p>
                </div>

            </div>
        </section>


        <!-- ================= AGENDA ================= -->
        <section class="pn-section" id="tab-agenda" role="tabpanel" aria-labelledby="t-agenda" hidden>
            <div class="pn-head">
                <div>
                    <h2>Agenda de citas</h2>
                    <p>Las citas que se agendan desde el sitio aparecen aquí.</p>
                </div>
            </div>

            <div class="pn-stats">
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-calendar-alt" aria-hidden="true"></i></span>
                    <div><strong id="stTotal">0</strong><span>Citas en total</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-calendar-day" aria-hidden="true"></i></span>
                    <div><strong id="stHoy">0</strong><span>Citas para hoy</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-hourglass-half" aria-hidden="true"></i></span>
                    <div><strong id="stPendientes">0</strong><span>Pendientes</span></div>
                </article>
                <article class="pn-stat">
                    <span class="pn-stat-icon"><i class="fa fa-users" aria-hidden="true"></i></span>
                    <div><strong id="stPacientes">0</strong><span>Pacientes</span></div>
                </article>
            </div>

            <div class="pn-card-box pn-table-box">
                <div class="pn-filters">
                    <div class="pn-search">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="search" id="buscarAgenda" placeholder="Buscar por nombre, correo o N° de paciente"
                            aria-label="Buscar cita" />
                    </div>
                    <select class="pn-input pn-select-sm" id="filtroEstado" aria-label="Filtrar por estado">
                        <option value="">Todos los estados</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="Atendida">Atendida</option>
                        <option value="Cancelada">Cancelada</option>
                    </select>
                </div>

                <div class="pn-table-wrap">
                    <table class="pn-table">
                        <thead>
                            <tr>
                                <th>N° paciente</th>
                                <th>Paciente</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Consulta</th>
                                <th>Dermatólogo</th>
                                <th>Estado</th>
                                <th><span class="pn-sr">Acciones</span></th>
                            </tr>
                        </thead>
                        <tbody id="tablaAgenda"></tbody>
                    </table>
                </div>

                <div class="pn-empty-box pn-empty-inline" id="vacioAgenda" hidden>
                    <p id="vacioAgendaTxt">Todavía no hay citas agendadas.</p>
                    <div class="pn-empty-actions">
                        <a class="pn-btn" href="index">Agendar desde el sitio</a>
                        <button type="button" class="pn-btn pn-btn-ghost" id="btnSeedCitas">Cargar citas de
                            ejemplo</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= RESPALDO ================= -->
        <section class="pn-section" id="tab-respaldo" role="tabpanel" aria-labelledby="t-respaldo" hidden>
            <div class="pn-head">
                <div>
                    <h2>Respaldo de datos</h2>
                    <p>Guarda una copia de las cuentas y los datos del sistema, y recupérala cuando la necesites.</p>
                </div>
            </div>

            <div class="db-grid">
                <div class="pn-card-box db-card">
                    <h3>Descargar respaldo</h3>
                    <p class="db-text">Descarga un archivo con las cuentas, citas, análisis, compras y productos actuales.</p>
                    <button type="button" class="pn-btn" id="btnRespaldo"><i class="fa fa-download" aria-hidden="true"></i> Descargar respaldo</button>
                    <p class="db-text db-small">Para que se cargue solo en cualquier computador, reemplaza el archivo <strong>js/datos-respaldo.js</strong> de tu proyecto por el que descargues.</p>
                </div>
                <div class="pn-card-box db-card">
                    <h3>Restaurar respaldo</h3>
                    <p class="db-text">Elige un archivo <strong>datos-respaldo.js</strong> descargado antes. Reemplaza los datos actuales.</p>
                    <label class="pn-btn pn-btn-ghost" for="fileRespaldo"><i class="fa fa-upload" aria-hidden="true"></i> Elegir archivo</label>
                    <input type="file" id="fileRespaldo" accept=".js,.json,application/json" class="pn-file" />
                </div>
                <div class="pn-card-box db-card">
                    <h3>Restablecer datos</h3>
                    <p class="db-text">Borra los datos actuales y vuelve a cargar los datos iniciales del archivo <strong>js/datos-respaldo.js</strong>.</p>
                    <button type="button" class="pn-btn pn-btn-ghost" id="btnReset"><i class="fa fa-undo" aria-hidden="true"></i> Restablecer datos</button>
                </div>
            </div>

            <div class="pn-card-box db-card">
                <h3>Contenido actual</h3>
                <dl class="db-facts" id="respaldoResumen"></dl>
            </div>
        </section>

    </main>

    <div class="pn-toasts" id="toasts" aria-live="polite"></div>
    <script>
        sessionStorage.setItem("dermacheck_sesion", JSON.stringify({
            id: <?php echo e(Auth::user()->user_id); ?>,
            nombre: "<?php echo e(Auth::user()->first_name); ?> <?php echo e(Auth::user()->last_name); ?>",
            correo: "<?php echo e(Auth::user()->email); ?>",
            rol: "administrador"
        }));
    </script>
    <script src="js/datos-respaldo.js"></script>
    <script src="js/auth.js"></script>
    <script src="js/charts.js"></script>
    <script src="js/panel.js"></script>
    <script src="js/dashboard-app.js"></script>
    <script src="js/mysql-sync.js"></script>

</body>
</html><?php /**PATH C:\Users\Lenovo\Desktop\dermacheck\resources\views/panel.blade.php ENDPATH**/ ?>