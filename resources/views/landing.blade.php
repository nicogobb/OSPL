<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zenda — Sistema de gestión para obras sociales</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <style>
        :root {
            --primary: #274156;
            --secondary: #1c6e8c;
            --light-bg: #f4f7fa;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            color: #333;
        }

        /* NAV */
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff !important;
            letter-spacing: 1px;
        }
        .navbar { background-color: var(--primary); }
        .nav-link { color: rgba(255,255,255,.8) !important; }
        .nav-link:hover { color: #fff !important; }
        .btn-nav {
            background: var(--secondary);
            color: #fff;
            border-radius: 20px;
            padding: 6px 20px;
            font-size: .9rem;
        }
        .btn-nav:hover { background: #155a73; color: #fff; }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: #fff;
            padding: 100px 0 80px;
        }
        .hero h1 { font-size: 2.8rem; font-weight: 700; line-height: 1.2; }
        .hero p.lead { font-size: 1.2rem; opacity: .9; }
        .btn-hero {
            background: #fff;
            color: var(--primary);
            font-weight: 600;
            border-radius: 25px;
            padding: 12px 32px;
            font-size: 1rem;
        }
        .btn-hero:hover { background: #e8f0f5; color: var(--primary); }
        .btn-hero-outline {
            border: 2px solid rgba(255,255,255,.7);
            color: #fff;
            border-radius: 25px;
            padding: 10px 32px;
            font-size: 1rem;
        }
        .btn-hero-outline:hover { background: rgba(255,255,255,.1); color: #fff; }

        /* MÓDULOS */
        .section-modules { padding: 80px 0; background: var(--light-bg); }
        .module-card {
            background: #fff;
            border-radius: 12px;
            padding: 28px 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            transition: transform .2s, box-shadow .2s;
            height: 100%;
        }
        .module-card:hover { transform: translateY(-4px); box-shadow: 0 6px 20px rgba(0,0,0,.1); }
        .module-icon {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 16px;
        }
        .module-icon i { font-size: 1.6rem; color: #fff; }
        .module-card h5 { font-weight: 600; color: var(--primary); margin-bottom: 8px; }
        .module-card p { font-size: .9rem; color: #666; margin: 0; }

        /* VENTAJAS */
        .section-features { padding: 80px 0; background: #fff; }
        .feature-item { display: flex; align-items: flex-start; margin-bottom: 32px; }
        .feature-icon {
            width: 44px; height: 44px; min-width: 44px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin-right: 16px;
        }
        .feature-icon i { font-size: 1.3rem; color: #fff; }
        .feature-text h6 { font-weight: 600; color: var(--primary); margin-bottom: 4px; }
        .feature-text p { font-size: .9rem; color: #666; margin: 0; }

        /* CTA */
        .section-cta {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: #fff;
            padding: 70px 0;
            text-align: center;
        }
        .section-cta h2 { font-weight: 700; margin-bottom: 16px; }
        .section-cta p { opacity: .9; margin-bottom: 32px; font-size: 1.1rem; }

        /* FOOTER */
        footer {
            background: #1a2e3d;
            color: rgba(255,255,255,.6);
            padding: 32px 0;
            text-align: center;
            font-size: .85rem;
        }
        footer span { color: rgba(255,255,255,.9); font-weight: 600; }

        .badge-saas {
            background: rgba(255,255,255,.15);
            color: #fff;
            border-radius: 20px;
            padding: 4px 14px;
            font-size: .8rem;
            letter-spacing: .5px;
            display: inline-block;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

{{-- NAV --}}
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">Zenda</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#nav">
            <i class='bx bx-menu' style="color:#fff;font-size:1.5rem"></i>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="#modulos">Módulos</a></li>
                <li class="nav-item"><a class="nav-link" href="#ventajas">Ventajas</a></li>
                <li class="nav-item ml-2">
                    <a href="mailto:contacto@zenda.com.ar" class="btn btn-nav">Solicitar demo</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge-saas">Plataforma SaaS · Multi-tenant</span>
                <h1>Gestión integral para obras sociales</h1>
                <p class="lead mt-3 mb-4">
                    Zenda digitaliza y centraliza autorizaciones médicas, traslados, auditoría, liquidaciones y más —
                    en un sistema accesible desde cualquier lugar, sin instalaciones ni servidores propios.
                </p>
                <a href="mailto:contacto@zenda.com.ar" class="btn btn-hero mr-3">Solicitar demo</a>
                <a href="#modulos" class="btn btn-hero-outline">Ver módulos</a>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center pt-4">
                <i class='bx bx-shield-quarter' style="font-size:180px;opacity:.15"></i>
            </div>
        </div>
    </div>
</section>

{{-- MÓDULOS --}}
<section class="section-modules" id="modulos">
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="font-weight:700;color:var(--primary)">Todo lo que tu obra social necesita</h2>
            <p class="text-muted">Módulos integrados, acceso por rol, desde cualquier dispositivo.</p>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="module-card">
                    <div class="module-icon"><i class='bx bx-file-blank'></i></div>
                    <h5>Autorizaciones</h5>
                    <p>Carga, seguimiento y resolución de órdenes médicas con notificación automática por email.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="module-card">
                    <div class="module-icon"><i class='bx bx-search-alt'></i></div>
                    <h5>Auditoría</h5>
                    <p>Gestión de autorizaciones urgentes con historial, adjuntos y generación de PDF.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="module-card">
                    <div class="module-icon"><i class='bx bx-heart'></i></div>
                    <h5>Salud Mental</h5>
                    <p>Módulo especializado con evoluciones clínicas e historial por afiliado.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="module-card">
                    <div class="module-icon"><i class='bx bx-ambulance'></i></div>
                    <h5>Traslados</h5>
                    <p>Solicitud y seguimiento de traslados con detalle de origen, destino y tipo de ambulancia.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="module-card">
                    <div class="module-icon"><i class='bx bx-calculator'></i></div>
                    <h5>Liquidaciones</h5>
                    <p>Consultas de autorizaciones, traslados, internaciones y medicación para el área contable.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="module-card">
                    <div class="module-icon"><i class='bx bx-refresh'></i></div>
                    <h5>Recupero</h5>
                    <p>Seguimiento de internaciones y recupero de gastos con historial completo por afiliado.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="module-card">
                    <div class="module-icon"><i class='bx bx-group'></i></div>
                    <h5>Gestión de afiliados</h5>
                    <p>Padrón actualizable desde Excel, estados ACTIVO/BAJA y búsqueda instantánea.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="module-card">
                    <div class="module-icon"><i class='bx bx-user-circle'></i></div>
                    <h5>Portal del afiliado</h5>
                    <p>Acceso propio para que los afiliados consulten su información y estado de cobertura.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="module-card">
                    <div class="module-icon"><i class='bx bx-bar-chart-alt-2'></i></div>
                    <h5>Reportes y PDFs</h5>
                    <p>Generación de documentos oficiales con membrete propio de cada obra social.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- VENTAJAS --}}
<section class="section-features" id="ventajas">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <h2 style="font-weight:700;color:var(--primary)">¿Por qué Zenda?</h2>
                <p class="text-muted mt-2 mb-4">
                    Diseñado específicamente para el contexto de las obras sociales argentinas, con la flexibilidad de adaptarse a cada organización.
                </p>
                <a href="mailto:contacto@zenda.com.ar" class="btn btn-hero" style="background:var(--primary);color:#fff;border-radius:25px;padding:12px 32px;">
                    Hablar con un asesor
                </a>
            </div>
            <div class="col-lg-7">
                <div class="feature-item">
                    <div class="feature-icon"><i class='bx bx-cloud'></i></div>
                    <div class="feature-text">
                        <h6>100% en la nube, sin instalaciones</h6>
                        <p>Accedé desde cualquier navegador. Sin servidores propios, sin actualizaciones manuales.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class='bx bx-lock-alt'></i></div>
                    <div class="feature-text">
                        <h6>Base de datos propia por cliente</h6>
                        <p>Cada obra social tiene su propia base de datos aislada. Tus datos son solo tuyos.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class='bx bx-customize'></i></div>
                    <div class="feature-text">
                        <h6>Branding y módulos personalizados</h6>
                        <p>Colores, nombre y módulos habilitados según la identidad de cada organización.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class='bx bx-user-check'></i></div>
                    <div class="feature-text">
                        <h6>Control de acceso por rol</h6>
                        <p>Admin, autorizaciones, auditoría, salud mental, liquidaciones, recupero y más.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class='bx bx-envelope'></i></div>
                    <div class="feature-text">
                        <h6>Notificaciones automáticas</h6>
                        <p>Emails de notificación al aprobar o rechazar autorizaciones, configurables por destino.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="section-cta">
    <div class="container">
        <h2>¿Tu obra social todavía gestiona en papel o en planillas?</h2>
        <p>Modernizate con Zenda. Pedí una demo sin compromiso y te mostramos cómo funciona.</p>
        <a href="mailto:contacto@zenda.com.ar" class="btn btn-hero" style="font-size:1.05rem;padding:14px 40px;">
            Contactanos
        </a>
    </div>
</section>

{{-- FOOTER --}}
<footer>
    <div class="container">
        <p class="mb-1"><span>Zenda</span> — Plataforma SaaS para obras sociales</p>
        <p class="mb-0">contacto@zenda.com.ar</p>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
