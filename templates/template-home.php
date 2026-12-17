<?php
/* Template Name: Inicio */
?>

<?php get_header(); ?>

<main class="home-main">
    <!-- Hero Banner Section -->
    <section class="hero-banner">
        <div class="container">
            <div class="hero-content">
                <h1>Todo gran proyecto comienza con un <span>buen cimiento.</span></h1>
                <span class="subtitle">Construimos más rápido. Sin sacrificar ni un detalle.</span>
                <p>Gestionamos tus licencias, diseños y estudios técnicos con procesos ágiles que respetan tu tiempo.</p>
                <div class="hero-buttons">
                    <a href="#" class="btn-contactos">Solicitar asesoría</a>
                    <a href="#" class="btn-ghost">Ver Proyectos</a>
                </div>
            </div>

            <div class="hero-form-box">
                <h3>Consulta rápida gratuita</h3>
                <form action="#" method="POST">
                    <div class="form-row">
                        <div class="form-group" style="flex: 1;">
                            <label for="nombre">Nombre</label>
                            <input type="text" id="nombre" name="nombre" placeholder="">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label for="telefono">Teléfono / WhatsApp</label>
                            <input type="text" id="telefono" name="telefono" placeholder="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="mensaje">¿Qué necesitas?</label>
                        <textarea id="mensaje" name="mensaje" rows="4"></textarea>
                    </div>
                    <p class="form-note">Un asesor se comunicará contigo.</p>
                    <button type="submit" class="btn-submit">Quiero que me contacten</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-icon">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/tiempo.png" alt="Icono Tiempo">
                </div>
                <div class="stat-text">
                    <span class="stat-number">+350 </br>Proyectos desarrollados</span>
                </div>
            </div>

            <div class="stat-item">
                <div class="stat-icon">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/tiempo.png" alt="Icono Tiempo">
                </div>
                <div class="stat-text">
                    <span class="stat-number">Desde 2019 </br>en el sector </span>
                </div>
            </div>

            <div class="stat-item">
                <div class="stat-icon">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/tiempo.png" alt="Icono Tiempo">
                </div>
                <div class="stat-text">
                    <span class="stat-number">100% </br>Acompañamiento integral</span>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Services Section -->
    <section class="services-section">
        <div class="services-container">
            <div class="section-header">
                <span class="top-title">Lo que hacemos</span>
                <h2>Soluciones para cada etapa de tu <span>proyecto</span></h2>
                <p>Ingeniería civil, arquitectura y pedagogía técnica especializada. Un equipo para cada una de tus necesidades.</p>
            </div>

            <div class="services-grid">
                <!-- Card 1 -->
                <div class="service-card">
                    <div class="card-header color-blue">Licencias & Trámites Urbanísticos</div>
                    <div class="card-image">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/section-edi.png" alt="Licencias">
                    </div>
                    <div class="card-content">
                        <h4>Licencias de Construcción</h4>
                        <h5>Todas las modalidades</h5>
                        <p>Gestionamos licencias de construcción con un servicio integral que incluye diseño arquitectónico, estructural, estudios técnicos y asesoría normativa desde el inicio.</p>
                        <a href="#" class="btn-card">Ver servicio</a>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="service-card">
                    <div class="card-header color-teal">Licencias & Trámites Urbanísticos</div>
                    <div class="card-image">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/section-edi.png" alt="Licencias">
                    </div>
                    <div class="card-content">
                        <h4>Diseño Arquitectónico</h4>
                        <h5>y Estructural</h5>
                        <p>Diseñamos proyectos arquitectónicos funcionales y estéticos, alineados con la normativa local, optimizando cada espacio y adaptándonos a tus necesidades, con visualizaciones realistas que reflejan tu visión.</p>
                        <a href="#" class="btn-card">Ver servicio</a>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="service-card">
                    <div class="card-header color-red">Licencias & Trámites Urbanísticos</div>
                    <div class="card-image">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/section-edi.png" alt="Licencias">
                    </div>
                    <div class="card-content">
                        <h4>Monitorías Académicas</h4>
                        <h5>&nbsp;</h5>
                        <p>Espacio de refuerzo teórico y práctico para estudiantes de ingeniería civil, arquitectura y áreas STEM, con una metodología dinámica que facilita comprender las materias como herramienta clave para el análisis y la vida académica.</p>
                        <a href="#" class="btn-card">Ver servicio</a>
                    </div>
                </div>
            </div>

            <div class="catalog-btn-wrapper">
                <a href="#" class="btn-catalog">Ver Catálogo de Servicios</a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>