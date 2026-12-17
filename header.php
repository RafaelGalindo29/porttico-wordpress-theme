<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="main-header">
        <div class="header-container">
            <div class="site-logo">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-wrapper">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/Logo.png"
                        alt="<?php bloginfo('name'); ?>">
                </a>
            </div>

            <div class="center-content">
                <div class="social-icons">
                    <a href="https://www.facebook.com/profile.php?id=61582421162942&locale=es_LA&_rdc=1&_rdr#"
                        target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/porttico.sas/" target="_blank" rel="noopener noreferrer"><i
                            class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@porttico.sas" target="_blank" rel="noopener noreferrer"><i
                            class="fab fa-tiktok"></i></a>
                    <a href="https://www.linkedin.com/in/p%C3%B3rttico-s-a-s-319bb8400/" target="_blank"
                        rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://www.youtube.com/@P%C3%B3rttico" target="_blank" rel="noopener noreferrer"><i
                            class="fab fa-youtube"></i></a>
                </div>

                <nav class="main-navigation">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_id' => 'primary-menu',
                        'container' => false,
                        'fallback_cb' => '__return_false',
                        'items_wrap' => '<ul id="%1$s" class="nav-menu">%3$s</ul>',
                    ));
                    ?>
                    <?php if (!has_nav_menu('primary')): ?>
                        <ul class="nav-menu">
                            <li class="menu-item current-menu-item"><a href="#">Inicio</a></li>
                            <li class="menu-item"><a href="#">Servicios</a></li>
                            <li class="menu-item"><a href="#">Proyectos</a></li>
                            <li class="menu-item"><a href="#">Nosotros</a></li>
                            <li class="menu-item"><a href="#">Blog</a></li>
                        </ul>
                        <?php
                    endif; ?>
                </nav>
            </div>

            <div class="header-right">
                <a href="https://porttico.com/#asesoria" class="btn-contacto">Contacto</a>
                <button class="mobile-menu-toggle" aria-label="Abrir menú">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>