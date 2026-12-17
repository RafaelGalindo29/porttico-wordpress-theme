<?php get_header(); ?>

<?php if (have_posts()):
    while (have_posts()):
        the_post(); ?>

        <!-- HERO -->
        <section class="proyecto-hero">
            <?php if (has_post_thumbnail()): ?>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/banner-proyecto.png" alt="Banner proyecto">
            <?php endif; ?>

            <div class="overlay"></div>

            <div class="hero-content">
                <h1 class="text-tittle-pagextra">
                    <?php the_title(); ?>
                </h1>
            </div>
        </section>

        <!-- INFO -->
        <section class="proyecto-info">
            <div class="container info-flex">

                <div class="info-text">
                    <a href="/proyectos" class="back">&lt; Volver al portafolio</a>

                    <h2>Sobre el proyecto</h2>
                    <p>
                        <?php the_field('descripcion'); ?>
                    </p>

                    <h3>Retos</h3>
                    <p>
                        <?php the_field('retos'); ?>
                    </p>
                </div>

                <div class="info-img">
                    <?php if (has_post_thumbnail()): ?>
                        <?php the_post_thumbnail('large', ['id' => 'main-gallery-img']); ?>

                        <div class="info-thumbnails">
                            <?php
                            // 1. Imagen Destacada (Siempre la primera opción para volver a ella)
                            $large_img_url = get_the_post_thumbnail_url(null, 'large');
                            the_post_thumbnail('thumbnail', ['class' => 'gallery-thumb', 'data-large' => $large_img_url]);

                            // 2. Obtener imágenes de ACF (imagen1, imagen2, imagen3)
                            $img1 = get_field('imagen1');
                            $img2 = get_field('imagen2');
                            $img3 = get_field('imagen3');

                            // 3. Imprimir cada una si existe. Soportan retorno tipo Array o URL.
                            if ($img1) {
                                $thumb1 = is_array($img1) ? $img1['sizes']['thumbnail'] : $img1;
                                $large1 = is_array($img1) ? (isset($img1['sizes']['large']) ? $img1['sizes']['large'] : $img1['url']) : $img1;
                                echo '<img src="' . esc_url($thumb1) . '" class="gallery-thumb wp-post-image" data-large="' . esc_url($large1) . '" />';
                            }
                            if ($img2) {
                                $thumb2 = is_array($img2) ? $img2['sizes']['thumbnail'] : $img2;
                                $large2 = is_array($img2) ? (isset($img2['sizes']['large']) ? $img2['sizes']['large'] : $img2['url']) : $img2;
                                echo '<img src="' . esc_url($thumb2) . '" class="gallery-thumb wp-post-image" data-large="' . esc_url($large2) . '" />';
                            }
                            if ($img3) {
                                $thumb3 = is_array($img3) ? $img3['sizes']['thumbnail'] : $img3;
                                $large3 = is_array($img3) ? (isset($img3['sizes']['large']) ? $img3['sizes']['large'] : $img3['url']) : $img3;
                                echo '<img src="' . esc_url($thumb3) . '" class="gallery-thumb wp-post-image" data-large="' . esc_url($large3) . '" />';
                            }
                            ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </section>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const mainImg = document.getElementById('main-gallery-img');
                const thumbs = document.querySelectorAll('.info-thumbnails img');

                if (mainImg && thumbs.length > 0) {
                    thumbs.forEach(thumb => {
                        thumb.addEventListener('click', function () {
                            let newSrc = this.src;

                            // Si hay un atributo data-large configurado, úsalo (mejor calidad)
                            if (this.dataset.large) {
                                newSrc = this.dataset.large;
                            } else if (newSrc.match(/-\d+x\d+(?=\.[a-zA-Z]+$)/)) {
                                // Intenta quitar el sufijo de tamaño de WP (-150x150) para obtener la original
                                newSrc = newSrc.replace(/-\d+x\d+(?=\.[a-zA-Z]+$)/, '');
                            }

                            mainImg.src = newSrc;
                            mainImg.removeAttribute('srcset');
                            mainImg.removeAttribute('sizes');
                        });
                    });
                }
            });
        </script>


        <!-- IMAGEN GRANDE O VIDEO -->
        <section class="proyecto-imagen-grande">
            <div class="container">
                <?php
                $video_url = get_field('video');
                $img = get_field('imagen_destacada_secundaria');

                if ($video_url): ?>
                    <div class="video-responsive">
                        <?php echo wp_oembed_get($video_url); ?>
                    </div>
                <?php elseif ($img): ?>
                    <img src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr($img['alt'] ?? ''); ?>" />
                <?php endif; ?>
            </div>
        </section>


        <!-- CTA -->
        <section class="proyecto-cta">
            <div class="container cta-flex">
                <div>
                    <h3>¿Tienes un proyecto similar?</h3>
                    <p>Cuéntanos — respondemos en menos de 24 horas</p>
                </div>

                <a href="/contacto" class="btn-cta">Solicitar asesoría</a>
            </div>
        </section>

    <?php endwhile; endif; ?>

<?php get_footer(); ?>
