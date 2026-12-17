<?php get_header(); ?>

<?php while (have_posts()):
    the_post(); 
    $cat_name = 'Blog';
    $categories = get_the_category();
    if (empty($categories)) {
        $categories = get_the_terms(get_the_ID(), 'category');
    }
    if (!empty($categories) && !is_wp_error($categories)) {
        $cat_name = $categories[0]->name;
    }
    ?>

    <section class="blog-single">

        <div class="blog-banner">
            <?php
            if (has_post_thumbnail()) {
                $banner_url = get_the_post_thumbnail_url(null, 'full');
            } else {
                $banner_url = get_stylesheet_directory_uri() . '/assets/img/banner-proyecto.png';
            }
            ?>
            <img src="<?php echo esc_url($banner_url); ?>" alt="Banner proyecto">
            <div class="blog-banner-overlay"></div>
            <div class="blog-banner-content">
                <h1>
                    <?php 
                    $custom_title = get_field('titulo');
                    if (!$custom_title) {
                        $custom_title = get_the_title();
                    }
                    echo esc_html($custom_title);
                    ?>
                </h1>
            </div>
        </div>

        <div class="container blog-container">

            <a href="/blog" class="blog-back">&lt; Volver</a>

            <div class="blog-content">
                <?php the_content(); ?>
            </div>

        </div>

    </section>
    
    <!-- SIGUE LEYENDO SECTION -->
    <section class="blog-related">
        <div class="container">
            <div class="related-header">
                <h2>Sigue leyendo</h2>
                <a href="/blog" class="related-view-all">Ver todos los artículos &gt;</a>
            </div>
            
            <div class="blog-grid">
                <?php
                // Fetch 3 related posts (removed category filter to always show latest posts)
                $args = array(
                    'post_type' => get_post_type(),
                    'posts_per_page' => 3,
                    'post__not_in' => array(get_the_ID()),
                );

                $related_query = new WP_Query($args);
                
                if ($related_query->have_posts()) :
                    while ($related_query->have_posts()) : $related_query->the_post();
                        
                        // Imagen
                        $rel_img_url = '';
                        if (has_post_thumbnail()) {
                            $rel_img_url = get_the_post_thumbnail_url(null, 'large');
                        } else {
                            $acf_img = get_field('imagen');
                            if ($acf_img) {
                                $rel_img_url = is_array($acf_img) ? $acf_img['url'] : $acf_img;
                            }
                        }

                        // Título
                        $rel_title = get_field('titulo');
                        if (!$rel_title) {
                            $rel_title = get_the_title();
                        }

                        // Descripción / Excerpt
                        $rel_desc = get_field('descripcion');
                        if (!$rel_desc) {
                            $rel_desc = get_the_excerpt();
                        }
                        $rel_excerpt = wp_trim_words($rel_desc, 15, '...');

                        // Link
                        $rel_link = get_field('link_boton');
                        if (!$rel_link) {
                            $rel_link = get_permalink();
                        }

                        // Texto Botón
                        $rel_texto_boton = get_field('texto_boton');
                        if (!$rel_texto_boton) {
                            $rel_texto_boton = 'Leer artículo';
                        }

                        // Categorías del post relacionado
                        $rel_categories = get_the_category();
                        $rel_tags_html = '';
                        if (!empty($rel_categories)) {
                            foreach ($rel_categories as $cat) {
                                $rel_tags_html .= '<span class="blog-tag">' . esc_html($cat->name) . '</span>';
                            }
                        } else {
                            $rel_tags_html = '<span class="blog-tag">Artículo</span>';
                        }
                        ?>
                        <div class="blog-card">
                            <div class="bc-img">
                                <?php if ($rel_img_url): ?>
                                    <img src="<?php echo esc_url($rel_img_url); ?>" alt="<?php echo esc_attr($rel_title); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="bc-content">
                                <div class="blog-tags-container">
                                    <?php echo $rel_tags_html; ?>
                                </div>
                                <h3><?php echo esc_html($rel_title); ?></h3>
                                <p><?php echo esc_html($rel_excerpt); ?></p>
                                <a href="<?php echo esc_url($rel_link); ?>" class="btn-leer"><?php echo esc_html($rel_texto_boton); ?></a>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
    </section>

<?php endwhile; ?>

<?php get_footer(); ?>