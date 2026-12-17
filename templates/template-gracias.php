<?php
/* Template Name: Gracias */
?>

<?php get_header(); ?>

<main class="gracias-main">
    <div class="gracias-container">
        
        <div class="gracias-icon-box">
            <i class="fas fa-check"></i>
        </div>

        <div class="gracias-content">
            <h1>¡Mensaje <span>Enviado!</span></h1>
            <p>Muchas gracias por contactar con <strong>Porttico</strong>. Hemos recibido tu información correctamente y un asesor especializado se comunicará contigo en breve.</p>
            
            <div class="gracias-actions">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-gracias btn-gracias-primary">Volver al Inicio</a>
                <a href="<?php echo esc_url(home_url('/servicios/')); ?>" class="btn-gracias btn-gracias-secondary">Ver nuestros servicios</a>
            </div>
        </div>

    </div>
</main>

<?php get_footer(); ?>
