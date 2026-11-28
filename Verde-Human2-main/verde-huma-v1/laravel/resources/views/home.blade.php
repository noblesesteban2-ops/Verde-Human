<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Verde Human | Turismo Rural</title>

    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">

    <style>
        /* =========================================
           ESTILOS ADICIONALES DEL SISTEMA Y WIREFRAMES
        ========================================= */

        .hidden {
            display: none !important;
        }

        .online-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 20px;
            background: #e5f7ea;
            color: #24733f;
            font-size: 13px;
            font-weight: bold;
        }

        .online-status.offline {
            background: #fde8e8;
            color: #a33a3a;
        }

        .status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #35a853;
        }

        .offline .status-dot {
            background: #d9534f;
        }

        /* DASHBOARD & PANELS */
        .dashboard {
            max-width: 1200px;
            margin: auto;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .dashboard-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,.08);
        }

        .dashboard-card h3 {
            margin-bottom: 10px;
        }

        .dashboard-number {
            font-size: 32px;
            font-weight: bold;
            color: #1f6f43;
        }

        /* PERFIL & TABLAS */
        .profile-box {
            background: white;
            padding: 30px;
            border-radius: 18px;
            max-width: 900px;
            margin: auto;
            box-shadow: 0 5px 20px rgba(0,0,0,.08);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .profile-avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #dff1e5;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 35px;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            margin-top: 15px;
        }

        .history-table th,
        .history-table td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .history-table th {
            background: #1f6f43;
            color: white;
        }

        /* PRODUCTOR */
        .producer-panel {
            background: white;
            padding: 30px;
            border-radius: 18px;
            max-width: 900px;
            margin: auto;
            box-shadow: 0 5px 20px rgba(0,0,0,.08);
        }

        .image-upload {
            border: 2px dashed #8dbb9d;
            padding: 30px;
            text-align: center;
            border-radius: 15px;
            margin-top: 10px;
        }

        .image-preview {
            display: block;
            width: min(100%, 360px);
            height: 220px;
            max-width: 100%;
            margin-top: 15px;
            margin-right: auto;
            margin-left: auto;
            border-radius: 10px;
            object-fit: cover;
        }

        .about-image {
            position: relative;
        }

        .about-image .plan_2 {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        .about-image .plan_2 img,
        .plan-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .producer-profile-overlay {
            position: fixed;
            inset: 0;
            z-index: 1200;
            display: grid;
            place-items: center;
            padding: 24px;
            background: rgba(18, 35, 25, 0.72);
        }

        .producer-profile-card {
            position: relative;
            display: grid;
            grid-template-columns: minmax(220px, 0.9fr) 1.1fr;
            width: min(100%, 760px);
            overflow: hidden;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        }

        .producer-profile-image {
            width: 100%;
            height: 100%;
            min-height: 340px;
            object-fit: cover;
        }

        .producer-profile-content {
            align-self: center;
            padding: 42px 36px;
        }

        .producer-profile-content h2 {
            margin: 8px 0;
            color: #123c28;
        }

        .producer-profile-role {
            color: #1f6f43;
            font-weight: 600;
        }

        .producer-profile-description {
            margin: 20px 0 0;
            color: #555;
            line-height: 1.7;
        }

        .producer-profile-close {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 1;
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border: 0;
            border-radius: 50%;
            background: #fff;
            color: #123c28;
            font-size: 28px;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }

        @media (max-width: 600px) {
            .producer-profile-card {
                grid-template-columns: 1fr;
                max-height: calc(100vh - 48px);
                overflow-y: auto;
            }

            .producer-profile-image {
                height: 240px;
                min-height: 0;
            }

            .producer-profile-content {
                padding: 28px 24px;
            }
        }

        /* BÚSQUEDA Y FILTROS (OMNIBOX) */
        .catalog-tools {
            display: grid;
            grid-template-columns: 1fr 220px 220px 180px;
            gap: 12px;
            margin-bottom: 30px;
        }

        .catalog-tools input,
        .catalog-tools select {
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
        }

        @media(max-width: 850px) {
            .catalog-tools {
                grid-template-columns: 1fr;
            }
        }

        /* CALENDARIO & HORARIOS */

        





        .reservation-system {
            background: white;
            color: #333;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,.08);
            max-width: 900px;
            margin: auto;
        }

        .calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            margin: 20px 0;
        }

        .calendar-day {
            border: 1px solid #ddd;
            padding: 13px 5px;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            background: #fff;
            font-weight: bold;
        }

        .calendar-day:hover:not(.disabled):not(.full) {
            background: #e8f5ec;
        }

        .calendar-day.available {
            border-color: #54a66f;
            color: #1f6f43;
        }

        .calendar-day.selected {
            background: #1f6f43 !important;
            color: white !important;
        }

        .calendar-day.full {
            background: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
            cursor: not-allowed;
        }

        .calendar-day.disabled {
            opacity: .35;
            cursor: not-allowed;
            background: #eee;
        }

        .calendar-day-placeholder {
            visibility: hidden;
        }

        .week-day {
            text-align: center;
            font-weight: bold;
            padding: 8px;
            background: #f2f8f3;
            border-radius: 6px;
        }

        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 10px;
            margin: 20px 0;
        }

        .schedule-btn {
            padding: 12px;
            border: 1px solid #bbb;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.2s;
        }

        .schedule-btn:hover {
            border-color: #1f6f43;
        }

        .schedule-btn.selected {
            background: #1f6f43;
            color: white;
            border-color: #1f6f43;
        }

        .capacity-box {
            background: #f2f8f3;
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
            font-size: 15px;
        }

        .timer {
            padding: 15px;
            background: #fff4dc;
            border: 1px solid #ffeba8;
            border-radius: 10px;
            color: #865d12;
            font-weight: bold;
            text-align: center;
            margin-top: 20px;
            font-size: 16px;
        }

        /* CHECKOUT */
        .checkout-box {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,.08);
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin: 20px 0;
        }

        .payment-method {
            border: 1px solid #ccc;
            padding: 18px;
            border-radius: 12px;
            cursor: pointer;
            text-align: center;
            font-weight: bold;
            transition: all 0.2s;
        }

        .payment-method:hover {
            border-color: #1f6f43;
        }

        .payment-method.selected {
            border: 2px solid #1f6f43;
            background: #eef8f1;
            color: #1f6f43;
        }

        .receipt {
            border: 2px dashed #1f6f43;
            padding: 30px;
            margin-top: 20px;
            background: #fafafa;
            border-radius: 12px;
        }

        .reference {
            font-size: 22px;
            font-weight: bold;
            color: #1f6f43;
            margin: 15px 0;
            letter-spacing: 1px;
        }

        /* IMPRESIÓN DEL COMPROBANTE */
        @media print {
            body * {
                visibility: hidden;
            }

            #receiptPrint,
            #receiptPrint * {
                visibility: visible;
            }

            #receiptPrint {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

<!-- =========================================
     HEADER
========================================= -->

<header class="header">

    <nav class="navbar">

        <div class="logo">
            <span class="logo-icon">🌿</span>
            <span>Verde <strong>Human</strong></span>
        </div>

        <button class="menu-btn" id="menuBtn">
            ☰
        </button>

        <ul class="nav-menu" id="navMenu">

            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#nosotros">Nosotros</a></li>
            <li><a href="#planes">Experiencias</a></li>
            <li><a href="#campesinos">Productores</a></li>
            <li><a href="#reservas">Reservas</a></li>
            <li><a href="#pagos">Pagos</a></li>
            <li><a href="{{ route('planes.index') }}">Planes en la base de datos</a></li>

            <li>
                <button class="btn-login" id="openLogin">
                    Iniciar sesión
                </button>
            </li>

            <li id="userMenu" class="user-menu hidden">

                <span id="userName"></span>

                <button class="btn-login" type="button" onclick="mostrarPerfil()">
                    Mi perfil
                </button>

                <button
                    class="btn-login hidden"
                    id="producerMenuButton"
                    type="button"
                    onclick="mostrarProductor()">
                    Panel Productor
                </button>

                <button
                    class="btn-login hidden"
                    id="adminMenuButton"
                    type="button"
                    onclick="mostrarAdmin()">
                    Administrar
                </button>

                <button class="btn-logout" id="logoutButton">
                    Cerrar sesión
                </button>

            </li>

        </ul>

    </nav>

</header>


<main>

<!-- =========================================
     INICIO
========================================= -->

<section class="hero" id="inicio">

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <span class="hero-tag">
            🌱 Conecta con la naturaleza
        </span>

        <h1>
            Vive experiencias
            <span>rurales únicas</span>
        </h1>

        <p>
            Descubre destinos, conoce comunidades campesinas
            y disfruta experiencias auténticas en contacto con
            la naturaleza.
        </p>

        <div class="hero-buttons">

            <a href="#planes" class="btn-primary">
                Explorar experiencias
            </a>

            <a href="#nosotros" class="btn-secondary">
                Conócenos
            </a>

        </div>

    </div>

</section>


<!-- =========================================
     ESTADÍSTICAS
========================================= -->

<section class="stats">

    <div class="stat-card">
        <span class="stat-number" data-number="3">0</span>
        <span class="stat-title">Experiencias</span>
    </div>

    <div class="stat-card">
        <span class="stat-number" data-number="3">0</span>
        <span class="stat-title">Productores</span>
    </div>

    <div class="stat-card">
        <span class="stat-number" data-number="3">0</span>
        <span class="stat-title">Destinos</span>
    </div>

    <div class="stat-card">
        <span class="stat-number" data-number="115">0</span>
        <span class="stat-title">Personas interesadas</span>
    </div>

</section>


<!-- =========================================
     NOSOTROS
========================================= -->

<section class="section" id="nosotros">

    <div class="section-header">

        <span class="section-tag">
            SOBRE NOSOTROS
        </span>

        <h2>
            Conectamos personas
            <span>con el campo</span>
        </h2>

        <p>
            Verde Human conecta visitantes con comunidades
            campesinas mediante experiencias rurales,
            culturales y naturales.
        </p>

    </div>

    <div class="about-container">

        <div class="about-image">

            <div class="plan_2">
                <img src="./img/cam_2.jpg" alt="Experiencia campesina">
            </div>

        </div>

        <div class="about-content">

            <h3>
                Una nueva forma de conocer Colombia
            </h3>

            <p>
                Nuestro propósito es crear un espacio donde
                campesinos y visitantes puedan encontrarse,
                compartir experiencias y generar nuevas
                oportunidades.
            </p>

            <div class="about-features">

                <div class="feature">
                    <span>🌱</span>
                    <div>
                        <h4>Naturaleza</h4>
                        <p>Experiencias en entornos naturales.</p>
                    </div>
                </div>

                <div class="feature">
                    <span>🤝</span>
                    <div>
                        <h4>Comunidad</h4>
                        <p>Apoyo a comunidades campesinas.</p>
                    </div>
                </div>

                <div class="feature">
                    <span>✨</span>
                    <div>
                        <h4>Experiencias</h4>
                        <p>Momentos únicos para nuestros visitantes.</p>
                    </div>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================
     HU-003: CATÁLOGO INTERACTIVO Y BÚSQUEDA AVANZADA
========================================= -->

<section class="section section-green" id="planes">

    <div class="section-header">

       

        <h2>
            Encuentra tu
            <span>experiencia</span>
        </h2>

        <p>
            Busca y filtra experiencias rurales mediante la barra omnibox y panel de filtros.
        </p>

    </div>


    <!-- MOTOR DE BÚSQUEDA Y FILTROS -->

    <div class="catalog-tools">

        <input
            type="search"
            id="searchPlan"
            placeholder="🔎 Buscar por título, palabra clave...">

        <select id="filterLocation">
            <option value="">Todas las ubicaciones</option>
            <option value="Rural">Rural</option>
            <option value="Finca">Finca</option>
            <option value="Montaña">Montaña</option>
        </select>

        <select id="filterCategory">
            <option value="">Todas las categorías</option>
            <option value="Naturaleza">Naturaleza</option>
            <option value="Campesino">Campesino</option>
            <option value="Aventura">Aventura</option>
        </select>

        <select id="filterPrice">
            <option value="">Cualquier precio</option>
            <option value="100000">Hasta $100.000</option>
            <option value="150000">Hasta $150.000</option>
            <option value="200000">Hasta $200.000</option>
        </select>

    </div>


    <!-- GALERÍA DE TARJETAS (CARDS) -->

    <div class="plans-container" id="plansContainer">

        <!-- PLAN 1 -->
        <article
            class="plan-card"
            data-name="Aventura Natural"
            data-location="Rural"
            data-category="Naturaleza"
            data-price="80000">

            <div class="plan-image plan-one">
            <img src="./img/img_2.jpg" alt="Aventura natural">
                <div class="plan-label">Naturaleza</div>
            </div>

            <div class="plan-content">
                <h3>Aventura Natural</h3>
                <p>Caminatas, paisajes y conexión directa con la naturaleza.</p>
                <div class="plan-info">
                    <span>📍 Rural</span>
                    <span>⏱ 1 día</span>
                </div>
                <div class="plan-footer">
                    <strong>$80.000</strong>
                    <button class="btn-plan" type="button" aria-haspopup="dialog" aria-controls="planModal">
                        Ver plan
                    </button>
                </div>
            </div>

        </article>

        <!-- PLAN 2 -->
        <article
            class="plan-card"
            data-name="Experiencia Campesina"
            data-location="Finca"
            data-category="Campesino"
            data-price="95000">

            <div class="plan-image plan-two">
                <img src="./img/cam_1.jpg" alt="Experiencia campesina">
                <div class="plan-label">Campesino</div>
            </div>

            <div class="plan-content">
                <h3>Experiencia Campesina</h3>
                <p>Conoce las tradiciones, cultivos y actividades cotidianas del campo.</p>
                <div class="plan-info">
                    <span>📍 Finca</span>
                    <span>⏱ 1 día</span>
                </div>
                <div class="plan-footer">
                    <strong>$95.000</strong>
                    <button class="btn-plan" type="button" aria-haspopup="dialog" aria-controls="planModal">
                        Ver plan
                    </button>
                </div>
            </div>

        </article>

        <!-- PLAN 3 -->
        <article
            class="plan-card"
            data-name="Fin de Semana Verde"
            data-location="Montaña"
            data-category="Aventura"
            data-price="180000">

            <div class="plan-image plan-three">
                <img src="./img/img_6.jpg" alt="Fin de semana verde">
                <div class="plan-label">Aventura</div>
            </div>

            <div class="plan-content">
                <h3>Fin de Semana Verde</h3>
                <p>Disfruta un fin de semana completo acampando y haciendo senderismo.</p>
                <div class="plan-info">
                    <span>📍 Montaña</span>
                    <span>⏱ 2 días</span>
                </div>
                <div class="plan-footer">
                    <strong>$180.000</strong>
                    <button class="btn-plan" type="button" aria-haspopup="dialog" aria-controls="planModal">
                        Ver plan
                    </button>
                </div>
            </div>

        </article>
        <!--PLAN 4-->
         <article
            class="plan-card"
            data-name="Caminata nocturna"
            data-location="Finca-Bello horizonte"
            data-category="Naturaleza"
            data-price="55000">

            <div class="plan-image plan-four">
                <img src="./img/sende.jpg" alt="Caminata nocturna">
                <div class="plan-label">Naturaleza</div>
            </div>

            <div class="plan-content">
                <h3>Caminata nocturna</h3>
                <p>Descubre la naturaleza en compañía de expertos locales durante una caminata nocturna.</p>
                <div class="plan-info">
                    <span>📍 Finca-Bello horizonte</span>
                    <span>⏱ 1 día</span>
                </div>
                <div class="plan-footer">
                    <strong>$55.000</strong>
                    <button class="btn-plan" type="button" aria-haspopup="dialog" aria-controls="planModal">
                        Ver plan
                    </button>
                </div>
            </div>

        </article>
<!--PLAN 5-->
         <article
            class="plan-card"
            data-name="Senderismo en la montaña"
            data-location="Montaña"
            data-category="aventura"
            data-price="120000">

            <div class="plan-image plan-five">
                <img src="./img/senderismo.jpg" alt="Senderismo en la montaña">
                <div class="plan-label">Aventura</div>
            </div>

            <div class="plan-content">
                <h3>Senderismo en la montaña</h3>
                <p>Explora los senderos de la montaña con expertos locales y disfruta de vistas panorámicas.</p>
                <div class="plan-info">
                    <span>📍 Montaña</span>
                    <span>⏱ 2 días</span>
                </div>
                <div class="plan-footer">
                    <strong>$120.000</strong>
                    <button class="btn-plan" type="button" aria-haspopup="dialog" aria-controls="planModal">
                        Ver plan
                    </button>
                </div>
            </div>

        </article>
        <!--PLAN 6-->
         <article
            class="plan-card"
            data-name="Rafting en el río"
            data-location="Río"
            data-category="aventura"
            data-price="150000">

            <div class="plan-image plan-six">
                <img src="./img/rafting.jpg" alt="Rafting en el río">
                <div class="plan-label">Aventura</div>
            </div>

            <div class="plan-content">
                <h3>Rafting en el río</h3>
                <p>Experimenta la emoción del rafting en las aguas bravas del río con guías expertos.</p>
                <div class="plan-info">
                    <span>📍 Río</span>
                    <span>⏱ 1 día</span>
                </div>
                <div class="plan-footer">
                    <strong>$150.000</strong>
                    <button class="btn-plan" type="button" aria-haspopup="dialog" aria-controls="planModal">
                        Ver plan
                    </button>
                </div>
            </div>

        </article>

    </div>

</section>


<!-- =========================================
     HU-002: PORTAL DE VISIBILIDAD RURAL
========================================= -->

<section class="section" id="campesinos">

    <div class="section-header">

     

        <h2>
            Conoce a nuestros
            <span>productores</span>
        </h2>

        <p>
            Historias, tradiciones y experiencias creadas desde el territorio.
        </p>

        <!-- Indicador Modo Offline / Online -->
        <div id="connectionStatus" class="online-status">
            <span class="status-dot"></span>
            <span id="connectionText">Modo online</span>
        </div>

    </div>


    <!-- PRODUCTORES VISIBLES -->

    <div class="farmers-container" id="farmersContainer">

        <div class="farmer-card">
        <img src="./img/camp_1.jpg" alt="Juan Rodríguez" class="farmer-avatar">
            <h3>Juan Rodríguez</h3>
            <span>Productor campesino</span>
            <p>Especialista en experiencias agrícolas y productos tradicionales del café.</p>
            <button class="btn-outline" onclick="mostrarTarjetaProductor(this)">
                Ver perfil
            </button>
        </div>

        <div class="farmer-card">
            <img src="./img/camp_2.jpg" alt="María González" class="farmer-avatar">
            <h3>María González</h3>
            <span>Anfitriona rural</span>
            <p>Ofrece experiencias gastronómicas típicas y talleres artesanales.</p>
            <button class="btn-outline" onclick="mostrarTarjetaProductor(this)">
                Ver perfil
            </button>
        </div>

        <div class="farmer-card">
            <img src="./img/camp_3.jpg" alt="Carlos Pérez" class="farmer-avatar">
            <h3>Carlos Pérez</h3>
            <span>Guía rural</span>
            <p>Experto en senderismo, mitos locales y recorridos ecológicos.</p>
            <button class="btn-outline" onclick="mostrarTarjetaProductor(this)">
                Ver perfil
            </button>
        </div>

    </div>

</section>


<!-- PANEL DEL PRODUCTOR (HU-002: GESTOR PERFIL RURAL) -->

<section class="section hidden" id="productorPanel">

    <div class="dashboard">

        <div class="dashboard-header">
            <div>
               
                <h2>Gestiona tu <span>perfil rural</span></h2>
            </div>
            <div class="online-status" id="panelOnlineStatus">
                <span class="status-dot"></span>
                <span>Modo Online</span>
            </div>
        </div>

        <div class="producer-panel">

            <form id="producerForm">

                <div class="form-group">
                    <label for="producerName">Nombre del productor / Finca</label>
                    <input type="text" id="producerName" placeholder="Ej: Finca La Esperanza" required>
                </div>

                <div class="form-group">
                    <label for="producerStory">Historia de la comunidad / Finca</label>
                    <textarea id="producerStory" rows="4" placeholder="Cuéntanos el origen e historia de tu territorio..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="producerTraditions">Tradiciones y Sabores</label>
                    <textarea id="producerTraditions" rows="4" placeholder="Describe las actividades, platos típicos o leyendas..." required></textarea>
                </div>

                <!-- Cargador con Compresión de Imágenes -->
                <div class="form-group">
                    <label>Imagen del Perfil / Experiencia (Cargador con compresión)</label>
                    <div class="image-upload">
                        <input type="file" id="producerImage" accept="image/*">
                        <p>Selecciona una imagen. Se comprimirá automáticamente para menor consumo de datos.</p>
                        <img id="imagePreview" class="image-preview hidden" alt="Vista previa">
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    Publicar / Guardar Información Rural
                </button>

            </form>

        </div>

    </div>

</section>


<!-- =========================================
     HU-004: CONTROL DE RESERVAS EN TIEMPO REAL
========================================= -->

<section class="section reservation-section" id="reservas">

    <div class="section-header">

    
        <h2>
            Reserva tu
            <span>experiencia</span>
        </h2>

        <p>
            Selecciona el plan, la fecha en el calendario y tu horario preferido.
        </p>

    </div>


    <div class="reservation-system">

        <!-- PASO 1: SELECCIÓN DE PLAN -->
        <div class="form-group">
            <h3>1. Experiencia seleccionada</h3>
            <select id="reservationPlan">
                <option value="">Selecciona una experiencia</option>
                <option value="Aventura Natural" data-price="80000">Aventura Natural - $80.000</option>
                <option value="Experiencia Campesina" data-price="95000">Experiencia Campesina - $95.000</option>
                <option value="Fin de Semana Verde" data-price="180000">Fin de Semana Verde - $180.000</option>
                <option value="Caminata nocturna" data-price="55000">Caminata nocturna - $55.000</option>
                <option value="Senderismo en la montaña" data-price="120000">Senderismo en la montaña - $120.000</option>
                <option value="Rafting en el río" data-price="150000">Rafting en el río - $150.000</option>     
            </select>
        </div>


        <!-- PASO 2: CALENDARIO INTERACTIVO (DÍAS DISPONIBLES/AGOTADOS) -->
        <h3>2. Selecciona la fecha de inicio y finalización</h3>
        <p>Selecciona primero el día de inicio y después el día en que termina la actividad.</p>

<div class="calendar-controls">
    <div class="form-group">
        <label for="mesCalendario">Selecciona el mes:</label>
        <select id="mesCalendario" name="mesCalendario">
            <option value="0">Enero</option>
            <option value="1">Febrero</option>
            <option value="2">Marzo</option>
            <option value="3">Abril</option>
            <option value="4">Mayo</option>
            <option value="5">Junio</option>
            <option value="6">Julio</option>
            <option value="7">Agosto</option>
            <option value="8">Septiembre</option>
            <option value="9">Octubre</option>
            <option value="10">Noviembre</option>
            <option value="11">Diciembre</option>
        </select>
    </div>

</div>

<p id="calendarMonthTitle" aria-live="polite"></p>
<p id="selectedReservationDates" aria-live="polite">Selecciona primero la fecha de inicio en el calendario.</p>


<!-- Días de la semana -->
<div class="calendar">
    <div class="week-day">Lun</div>
    <div class="week-day">Mar</div>
    <div class="week-day">Mié</div>
    <div class="week-day">Jue</div>
    <div class="week-day">Vie</div>
    <div class="week-day">Sáb</div>
    <div class="week-day">Dom</div>
</div>

<!-- Aquí aparecen los días del calendario -->


   

        <div id="calendarDays" class="calendar" style="margin-top:0;"></div>


        <!-- PASO 3: SELECTOR DE TURNOS / HORARIOS -->
        <h3>3. Selecciona un horario</h3>

        <div id="scheduleGrid" class="schedule-grid">
            <button type="button" class="schedule-btn" data-time="08:00 AM">08:00 AM</button>
            <button type="button" class="schedule-btn" data-time="10:00 AM">10:00 AM</button>
            <button type="button" class="schedule-btn" data-time="01:00 PM">01:00 PM</button>
            <button type="button" class="schedule-btn" data-time="03:00 PM">03:00 PM</button>
        </div>


        <!-- PASO 4: CUPOS Y PERSONAS -->
        <div class="capacity-box">
            <strong>Estado de cupos: </strong>
            <span id="availableCapacity">Por favor selecciona una fecha</span>
        </div>

        <div class="form-group">
            <label for="reservationPeople">Número de personas</label>
            <input type="number" id="reservationPeople" min="1" max="10" value="1">
        </div>

        <button type="button" class="btn-submit" id="continueReservation">
            Confirmar Reserva y Bloquear Cupo
        </button>


        <!-- TEMPORIZADOR DE RETENCIÓN DE 15 MINUTOS -->
        <div id="reservationTimer" class="timer hidden">
            ⏱ ⌛ Retención de cupo activa. Completa tu pago en los próximos:
            <span id="timerValue" style="font-size: 20px; text-decoration: underline;">15:00</span>
        </div>

    </div>

</section>


<!-- =========================================
     HU-005: MÓDULO DE PROCESAMIENTO SEGURO DE PAGOS
========================================= -->

<section class="section payment-section" id="pagos">

    <div class="section-header">

     

        <h2>
            Procesa tu
            <span>pago</span>
        </h2>

        <p>
            Revisa el desglose de tu reserva y confirma el pago.
        </p>

    </div>


    <div id="checkoutBox" class="checkout-box">

        <div id="checkoutEmpty">
            <div style="font-size: 50px; text-align: center; margin-bottom: 10px;">💳</div>
            <h3 style="text-align: center;">Checkout de pago vaciador</h3>
            <p style="text-align: center;">Debes completar primero una reserva en la sección superior.</p>
        </div>


        <div id="checkoutContent" class="hidden">

            <h3>Desglose de la reserva</h3>

            <div class="dashboard-card" style="margin-bottom: 20px;">
                <p><strong>Experiencia:</strong> <span id="checkoutPlan"></span></p>
                <p><strong>Fecha de inicio:</strong> <span id="checkoutDate"></span></p>
                <p><strong>Fecha de finalización:</strong> <span id="checkoutEndDate"></span></p>
                <p><strong>Horario:</strong> <span id="checkoutTime"></span></p>
                <p><strong>Personas:</strong> <span id="checkoutPeople"></span></p>
                <hr style="margin: 10px 0;">
                <h3>Total a pagar: <span id="checkoutTotal" style="color:#1f6f43;"></span></h3>
            </div>


            <h3>Selector de pasarela de pago</h3>

            <div class="payment-methods">
                <div class="payment-method" data-method="PSE">
                    🏦<br>PSE
                </div>
                <div class="payment-method" data-method="Tarjeta">
                    💳<br>Tarjeta
                </div>
                <div class="payment-method" data-method="Billetera">
                    📱<br>Billetera
                </div>
            </div>

            <div class="form-group">
                <label for="paymentEmail">Correo para envío del comprobante digital</label>
                <input type="email" id="paymentEmail" placeholder="correo@ejemplo.com" required>
            </div>

            <button type="button" class="btn-submit" id="payButton">
                Pagar y Generar Comprobante
            </button>

        </div>


        <!-- COMPROBANTE DIGITAL CON REFERENCIA ÚNICA Y DESCARGA EN PDF -->

        <div id="receiptPrint" class="receipt hidden">

            <h2 style="color: #1f6f43; margin-bottom: 5px;">🌿 Verde Human</h2>
            <h3>Comprobante Digital de Pago</h3>
            <hr style="margin: 15px 0;">

            <p><strong>Referencia Única:</strong></p>
            <div id="receiptReference" class="reference"></div>

            <p><strong>Experiencia:</strong> <span id="receiptPlan"></span></p>
            <p><strong>Fecha de inicio:</strong> <span id="receiptDate"></span></p>
            <p><strong>Fecha de finalización:</strong> <span id="receiptEndDate"></span></p>
            <p><strong>Horario:</strong> <span id="receiptTime"></span></p>
            <p><strong>Personas:</strong> <span id="receiptPeople"></span></p>
            <p><strong>Método de pago:</strong> <span id="receiptMethod"></span></p>
            <p><strong>Total pagado:</strong> <span id="receiptTotal"></span></p>
            <p><strong>Cliente:</strong> <span id="receiptUser"></span></p>

            <hr style="margin: 15px 0;">
            <p>¡Gracias por apoyar el turismo rural con Verde Human!</p>

            <button type="button" class="btn-primary no-print" onclick="window.print()" style="margin-top: 15px;">
                📄 Descargar / Guardar en PDF
            </button>

        </div>

    </div>

</section>


<!-- =========================================
     HU-001: PERFIL DEL USUARIO Y HISTORIAL
========================================= -->

<section class="section hidden" id="perfilSection">

    <div class="section-header">

  

        <h2>
            Mi <span>Perfil</span>
        </h2>

    </div>


    <div class="profile-box">

        <div class="profile-header">
            <div class="profile-avatar">👤</div>
            <div>
                <h3 id="profileName">Usuario</h3>
                <p id="profileEmail">correo@ejemplo.com</p>
                <span id="profileRole" style="background:#1f6f43; color:white; padding:3px 10px; border-radius:12px; font-size:12px; font-weight:bold;">Cliente</span>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3>Reservas Activas</h3>
                <div class="dashboard-number" id="profileReservations">0</div>
            </div>
            <div class="dashboard-card">
                <h3>Pagos Realizados</h3>
                <div class="dashboard-number" id="profilePayments">0</div>
            </div>
        </div>

        <h3>Tabla de Historial de Reservas y Pagos</h3>

        <div style="overflow-x:auto;">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Ref. / Experiencia</th>
                        <th>Fecha & Hora</th>
                        <th>Personas</th>
                        <th>Monto</th>
                        <th>Estado Pago</th>
                    </tr>
                </thead>
                <tbody id="historyTable">
                    <!-- Se llena dinámicamente con JS -->
                </tbody>
            </table>
        </div>

    </div>

</section>


<!-- =========================================
     HU-001: PANEL ADMINISTRADOR Y CRUD DE USUARIOS
========================================= -->

<section class="section hidden" id="adminSection">

    <div class="dashboard">

        <div class="section-header">

            <h2>Gestión de <span>Usuarios y Accesos</span></h2>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3>Total Usuarios</h3>
                <div class="dashboard-number" id="adminUserCount">0</div>
            </div>
            <div class="dashboard-card">
                <h3>Total Reservas</h3>
                <div class="dashboard-number" id="adminReservationCount">0</div>
            </div>
        </div>

        <!-- FORMULARIO DE EDICIÓN DEL CRUD -->
        <div class="producer-panel" style="margin-bottom: 30px;">
            <h3>Gestionar / Editar Usuario</h3>
            <form id="adminUserForm" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
                <input type="hidden" id="crudUserId">
                <div>
                    <label>Nombre:</label>
                    <input type="text" id="crudNombre" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc;">
                </div>
                <div>
                    <label>Correo:</label>
                    <input type="email" id="crudCorreo" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc;">
                </div>
                <div>
                    <label>Rol:</label>
                    <select id="crudRol" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc;">
                        <option value="Cliente">Cliente</option>
                        <option value="Empresario">Empresario</option>
                        
                    
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <div style="grid-column: 1 / -1;">
                    <button type="button" class="btn-submit" onclick="actualizarUsuario()">Guardar Cambios</button>
                </div>
            </form>
        </div>

        <div class="dashboard-card">
            <h3>Lista de Usuarios Registrados</h3>
            <div style="overflow-x:auto;">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="adminUsersTable">
                        <!-- Cargado dinámicamente -->
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</section>

</main>


<!-- =========================================
     FOOTER
========================================= -->

<footer class="footer">

    <div class="footer-container">

        <div class="footer-brand">
            <div class="logo">
                <span class="logo-icon">🌿</span>
                <span>Verde <strong>Human</strong></span>
            </div>
            <p>Conectando personas, campo y naturaleza.</p>
        </div>

        <div class="footer-links">
            <h4>Navegación</h4>
            <a href="#inicio">Inicio</a>
            <a href="#nosotros">Nosotros</a>
            <a href="#planes">Experiencias</a>
            <a href="#reservas">Reservas</a>
        </div>

        <div class="footer-links">
            <h4>Contacto</h4>
            <span>📍 Colombia</span>
            <span>📧 contacto@verdehuman.com</span>
            <span>📞 +57 300 000 0000</span>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 Verde Human. Todos los derechos reservados.</p>
    </div>

</footer>




<div class="modal" id="loginModal">

    <div class="modal-content">

        <button class="modal-close" id="closeLogin">×</button>

        <div class="modal-icon">👤</div>

        <h2>Iniciar sesión</h2>
        <p id="loginStatus" role="status" aria-live="polite"></p>

        <form id="loginForm" action="/include/login.php" method="POST">

            <div class="form-group">
                <label for="loginEmail">Correo</label>
                <input type="email" id="loginEmail" name="correo" placeholder="correo@ejemplo.com" required>
            </div>

            <div class="form-group">
                <label for="loginPassword">Contraseña</label>
                <input type="password" id="loginPassword" name="contrasena" placeholder="********" required>
            </div>

            <button type="submit" class="btn-submit">Ingresar</button>

        </form>

        <p class="register-text">
            ¿No tienes cuenta?
            <a href="#" id="openRegister">Regístrate</a>
        </p>

    </div>

</div>



<div class="modal" id="registerModal">

    <div class="modal-content">

        <button class="modal-close" id="closeRegister">×</button>

        <div class="modal-icon">🌱</div>

        <h2>Crear cuenta</h2>
       
        <form id="registerForm" action="/include/registrar.php" method="POST">

            <div class="form-group">

                 <div class="form-group">
                <label for="registerName">N° documento </label>
                <input type="number" id="id_documento" name="id_documento" placeholder="tu documento" min="100" step="1" required>
            </div>
                
                <label for="registerName">Nombres </label>
                <input type="text" id="registerName" name="nombre" placeholder="Tu nombre " minlength="3" required>
            </div>


             <div class="form-group">
                <label for="registerName">Apellidos </label>
                <input type="text" id="registerApellido" name="apellido" placeholder="Tu apellido " minlength="3" required>
            </div>

            <div class="form-group">
                <label for="registerEmail">Correo electrónico</label>
                <input type="email" id="registerEmail" name="correo" placeholder="correo@ejemplo.com" required>
            </div>

            <div class="form-group">
                <label for="registerPassword">Contraseña</label>
                <input type="password" id="registerPassword" name="contrasena" placeholder="Mínimo 6 caracteres" minlength="6" required>
            </div>

            <div class="form-group">
                <label for="registerPasswordConfirm">Confirmar contraseña</label>
                <input type="password" id="registerPasswordConfirm" name="confirmacion" placeholder="Repite tu contraseña" minlength="6" required>
            </div>

            <label class="terms">
                <input type="checkbox" id="registerTerms" name="aceptaTerminos" value="1" required>
                <span>Acepto los términos y condiciones.</span>
            </label>

            <button type="submit" name="send" class="btn-submit">Crear mi cuenta</button>

        </form>

        <p class="register-text">
            ¿Ya tienes una cuenta?
            <a href="#" id="backToLogin">Inicia sesión</a>
        </p>

    </div>

</div>


<!-- =========================================
     MODAL VER PLAN
========================================= -->

<div class="modal" id="planModal" aria-hidden="true">

    <article class="modal-content plan-modal-content" role="dialog" aria-modal="true" aria-labelledby="selectedPlan">

        <button class="modal-close" id="closePlan" type="button" aria-label="Cerrar información del plan">×</button>

        <img class="plan-modal-image" id="selectedPlanImage" alt="">

        <h2 id="selectedPlan">Plan</h2>
        <span class="plan-modal-category" id="selectedPlanCategory"></span>
        <p class="plan-modal-description" id="selectedPlanDescription"></p>
        <div class="plan-modal-info">
            <span id="selectedPlanLocation"></span>
            <span id="selectedPlanDuration"></span>
        </div>
        <strong class="plan-modal-price" id="selectedPlanPrice"></strong>

        <button class="btn-submit" id="reservePlan" type="button">
            Reservar este plan
        </button>

    </article>

</div>


<div class="producer-profile-overlay hidden" id="producerProfileOverlay" aria-hidden="true">
    <article class="producer-profile-card" role="dialog" aria-modal="true" aria-labelledby="producerProfileName">
        <button class="producer-profile-close" id="closeProducerProfile" type="button" aria-label="Cerrar perfil">×</button>
        <img class="producer-profile-image" id="producerProfileImage" alt="">
        <div class="producer-profile-content">
            <span class="producer-profile-role" id="producerProfileRole"></span>
            <h2 id="producerProfileName"></h2>
            <p class="producer-profile-description" id="producerProfileDescription"></p>
        </div>
    </article>
</div>


<!-- SCRIPT PRINCIPAL -->
<script src="./js/app.js"></script>
<script>
    let lastProducerProfileTrigger = null;

    function mostrarTarjetaProductor(button) {
        const producerCard = button.closest(".farmer-card");
        const profileImage = producerCard.querySelector("img");

        lastProducerProfileTrigger = button;
        document.getElementById("producerProfileImage").src = profileImage.src;
        document.getElementById("producerProfileImage").alt = profileImage.alt;
        document.getElementById("producerProfileName").textContent = producerCard.querySelector("h3").textContent;
        document.getElementById("producerProfileRole").textContent = producerCard.querySelector("span").textContent;
        document.getElementById("producerProfileDescription").textContent = producerCard.querySelector("p").textContent;

        const overlay = document.getElementById("producerProfileOverlay");
        overlay.classList.remove("hidden");
        overlay.setAttribute("aria-hidden", "false");
        document.getElementById("closeProducerProfile").focus();
    }

    function cerrarTarjetaProductor() {
        const overlay = document.getElementById("producerProfileOverlay");
        overlay.classList.add("hidden");
        overlay.setAttribute("aria-hidden", "true");
        lastProducerProfileTrigger?.focus();
    }

    document.getElementById("closeProducerProfile").addEventListener("click", cerrarTarjetaProductor);
    document.getElementById("producerProfileOverlay").addEventListener("click", (event) => {
        if (event.target.id === "producerProfileOverlay") cerrarTarjetaProductor();
    });
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && !document.getElementById("producerProfileOverlay").classList.contains("hidden")) {
            cerrarTarjetaProductor();
        }
    });
</script>

</body>
</html>